<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Message;

class SmsService
{
    protected $apiUrl;
    protected $apiKey;
    protected $apiSecret;

    public function __construct()
    {
        $this->apiUrl = config('services.sms.api_url');
        $this->apiKey = config('services.sms.api_key');
        $this->apiSecret = config('services.sms.api_secret');
    }

    /**
     * Send SMS message via API
     */
    public function sendMessage(string $from, string $to, string $content): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl . '/messages', [
                'from' => $from,
                'to' => $to,
                'text' => $content,
                'webhook_url' => config('services.sms.webhook_url'),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('SMS sent successfully', [
                    'from' => $from,
                    'to' => $to,
                    'message_id' => $data['id'] ?? null,
                ]);

                return $data;
            } else {
                $error = $response->json()['error'] ?? 'Unknown error';
                Log::error('SMS sending failed', [
                    'from' => $from,
                    'to' => $to,
                    'error' => $error,
                    'status' => $response->status(),
                ]);

                throw new \Exception('SMS API Error: ' . $error);
            }
        } catch (\Exception $e) {
            Log::error('SMS service exception', [
                'from' => $from,
                'to' => $to,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Handle incoming SMS webhook
     */
    public function handleIncomingMessage(array $data): Message
    {
        // Find user by caller ID (to_number in webhook)
        $callerId = \App\Models\CallerId::where('phone_number', $data['to'])->first();
        
        if (!$callerId) {
            Log::warning('Received SMS for unknown caller ID', ['to' => $data['to']]);
            throw new \Exception('Unknown caller ID: ' . $data['to']);
        }

        // Get the first user assigned to this caller ID
        $user = $callerId->users()->first();
        
        if (!$user) {
            Log::warning('No user assigned to caller ID', ['caller_id' => $data['to']]);
            throw new \Exception('No user assigned to caller ID: ' . $data['to']);
        }

        // Create message in inbox
        $message = Message::create([
            'user_id' => $user->id,
            'from_number' => $data['from'],
            'to_number' => $data['to'],
            'content' => $data['text'],
            'folder' => 'inbox',
            'status' => 'received',
            'external_id' => $data['id'] ?? null,
            'metadata' => $data,
        ]);

        Log::info('Incoming SMS processed', [
            'message_id' => $message->id,
            'from' => $data['from'],
            'to' => $data['to'],
            'user_id' => $user->id,
        ]);

        return $message;
    }

    /**
     * Handle delivery status webhook
     */
    public function handleDeliveryStatus(array $data): ?Message
    {
        $message = Message::where('external_id', $data['id'])->first();
        
        if (!$message) {
            Log::warning('Delivery status for unknown message', ['external_id' => $data['id']]);
            return null;
        }

        $message->status = $data['status'];
        
        if ($data['status'] === 'delivered' && isset($data['delivered_at'])) {
            $message->delivered_at = $data['delivered_at'];
        }

        $message->metadata = array_merge($message->metadata ?? [], $data);
        $message->save();

        Log::info('Message status updated', [
            'message_id' => $message->id,
            'external_id' => $data['id'],
            'status' => $data['status'],
        ]);

        return $message;
    }

    /**
     * Get message status from API
     */
    public function getMessageStatus(string $externalId): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->get($this->apiUrl . '/messages/' . $externalId);

            if ($response->successful()) {
                return $response->json();
            } else {
                throw new \Exception('Failed to get message status');
            }
        } catch (\Exception $e) {
            Log::error('Failed to get message status', [
                'external_id' => $externalId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Validate phone number format
     */
    public function validatePhoneNumber(string $phoneNumber): bool
    {
        // Basic international phone number validation
        return preg_match('/^\+?[1-9]\d{1,14}$/', $phoneNumber);
    }

    /**
     * Format phone number for API
     */
    public function formatPhoneNumber(string $phoneNumber): string
    {
        // Remove all non-digit characters except +
        $cleaned = preg_replace('/[^\d+]/', '', $phoneNumber);
        
        // Add + if not present and doesn't start with 00
        if (!str_starts_with($cleaned, '+') && !str_starts_with($cleaned, '00')) {
            $cleaned = '+' . $cleaned;
        }
        
        return $cleaned;
    }
}
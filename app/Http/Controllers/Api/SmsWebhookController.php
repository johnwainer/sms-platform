<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\SmsService;
use Illuminate\Support\Facades\Log;

class SmsWebhookController extends Controller
{
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Handle incoming SMS webhook
     */
    public function incoming(Request $request)
    {
        try {
            Log::info('Incoming SMS webhook received', $request->all());

            $data = $request->validate([
                'id' => 'nullable|string',
                'from' => 'required|string',
                'to' => 'required|string',
                'text' => 'required|string',
                'timestamp' => 'nullable|string',
            ]);

            $message = $this->smsService->handleIncomingMessage($data);

            return response()->json([
                'success' => true,
                'message_id' => $message->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to process incoming SMS webhook', [
                'error' => $e->getMessage(),
                'data' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Handle delivery status webhook
     */
    public function status(Request $request)
    {
        try {
            Log::info('SMS status webhook received', $request->all());

            $data = $request->validate([
                'id' => 'required|string',
                'status' => 'required|string|in:sent,delivered,failed,expired',
                'delivered_at' => 'nullable|string',
                'error_code' => 'nullable|string',
                'error_message' => 'nullable|string',
            ]);

            $message = $this->smsService->handleDeliveryStatus($data);

            return response()->json([
                'success' => true,
                'message_id' => $message ? $message->id : null,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to process SMS status webhook', [
                'error' => $e->getMessage(),
                'data' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 400);
        }
    }
}
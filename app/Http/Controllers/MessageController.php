<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\SmsService;

class MessageController extends Controller
{
    /**
     * Display a listing of messages.
     */
    public function index()
    {
        return $this->folder('inbox');
    }

    /**
     * Display messages by folder.
     */
    public function folder($folder)
    {
        $user = Auth::user();
        $messages = $user->messages()
            ->where('folder', $folder)
            ->latest()
            ->paginate(15);

        return view('messages.index', compact('messages', 'folder'));
    }

    /**
     * Show the form for creating a new message.
     */
    public function create()
    {
        $callerIds = Auth::user()->callerIds()->where('is_active', true)->get();
        return view('messages.create', compact('callerIds'));
    }

    /**
     * Store a newly created message.
     */
    public function store(Request $request)
    {
        $request->validate([
            'caller_id' => 'required|exists:caller_ids,id',
            'to_number' => 'required|string|max:20',
            'message_body' => 'required|string|max:1000',
            'action' => 'required|in:send,draft',
        ]);

        // Verify user has access to the caller ID
        $callerId = Auth::user()->callerIds()->findOrFail($request->caller_id);

        $messageData = [
            'user_id' => Auth::id(),
            'from_number' => $callerId->phone_number,
            'to_number' => $request->to_number,
            'content' => $request->message_body,
        ];

        $successMessage = 'Message saved as draft!';
        $errorMessage = null;

        if ($request->action === 'send') {
            try {
                $smsService = app(SmsService::class);
                $apiResponse = $smsService->sendMessage($callerId->phone_number, $request->to_number, $request->message_body);

                $messageData['status'] = 'sent';
                $messageData['folder'] = 'sent';
                $messageData['sent_at'] = now();
                $messageData['external_id'] = $apiResponse['id'] ?? null;
                $messageData['metadata'] = $apiResponse;

                $successMessage = 'Message sent successfully!';
            } catch (\Throwable $e) {
                $messageData['status'] = 'draft';
                $messageData['folder'] = 'drafts';
                $errorMessage = 'Failed to send SMS: ' . $e->getMessage();
                $successMessage = 'Message saved as draft.';
            }
        } else {
            $messageData['status'] = 'draft';
            $messageData['folder'] = 'drafts';
        }

        Message::create($messageData);

        $redirect = redirect()->route('messages.index')->with('success', $successMessage);
        if ($errorMessage) {
            $redirect->with('error', $errorMessage);
        }
        return $redirect;
    }

    /**
     * Display the specified message.
     */
    public function show(Message $message)
    {
        // Ensure user owns the message
        if ($message->user_id !== Auth::id()) {
            abort(403);
        }

        return view('messages.show', compact('message'));
    }

    /**
     * Show the form for editing the specified message.
     */
    public function edit(Message $message)
    {
        // Ensure user owns the message and it's a draft
        if ($message->user_id !== Auth::id() || $message->status !== 'draft') {
            abort(403);
        }

        $callerIds = Auth::user()->callerIds()->where('is_active', true)->get();
        return view('messages.edit', compact('message', 'callerIds'));
    }

    /**
     * Update the specified message.
     */
    public function update(Request $request, Message $message)
    {
        // Ensure user owns the message and it's a draft
        if ($message->user_id !== Auth::id() || $message->status !== 'draft') {
            abort(403);
        }

        $request->validate([
            'caller_id' => 'required|exists:caller_ids,id',
            'to_number' => 'required|string|max:20',
            'message_body' => 'required|string|max:1000',
            'action' => 'required|in:send,draft',
        ]);

        // Verify user has access to the caller ID
        $callerId = Auth::user()->callerIds()->findOrFail($request->caller_id);

        $messageData = [
            'from_number' => $callerId->phone_number,
            'to_number' => $request->to_number,
            'content' => $request->message_body,
        ];

        $successMessage = 'Message updated successfully!';
        $errorMessage = null;

        if ($request->action === 'send') {
            try {
                $smsService = app(SmsService::class);
                $apiResponse = $smsService->sendMessage($callerId->phone_number, $request->to_number, $request->message_body);

                $messageData['status'] = 'sent';
                $messageData['folder'] = 'sent';
                $messageData['sent_at'] = now();
                $messageData['external_id'] = $apiResponse['id'] ?? null;
                $messageData['metadata'] = $apiResponse;

                $successMessage = 'Message sent successfully!';
            } catch (\Throwable $e) {
                $errorMessage = 'Failed to send SMS: ' . $e->getMessage();
                // Keep as draft on failure to send
            }
        }

        $message->update($messageData);

        $redirect = redirect()->route('messages.index')->with('success', $successMessage);
        if ($errorMessage) {
            $redirect->with('error', $errorMessage);
        }
        return $redirect;
    }

    /**
     * Remove the specified message.
     */
    public function destroy(Message $message)
    {
        // Ensure user owns the message
        if ($message->user_id !== Auth::id()) {
            abort(403);
        }

        if ($message->folder === 'trash') {
            // Permanently delete if already in trash
            $message->delete();
            $successMessage = 'Message permanently deleted!';
        } else {
            // Move to trash
            $message->update(['folder' => 'trash']);
            $successMessage = 'Message moved to trash!';
        }

        return redirect()->back()
            ->with('success', $successMessage);
    }
}

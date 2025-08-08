@extends('layouts.app')

@section('title', 'Reply to Message - SMS Platform')
@section('page-title', 'Reply to Message')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Original message -->
    <div class="bg-gray-50 border border-gray-200 rounded-lg">
        <div class="px-4 py-3 border-b border-gray-200">
            <h3 class="text-sm font-medium text-gray-900">Original Message</h3>
        </div>
        <div class="px-4 py-4">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <i class="fas fa-envelope text-blue-500"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-sm">
                        <span class="font-medium text-gray-900">From:</span>
                        <span class="text-gray-700">{{ $message->from_number }}</span>
                    </div>
                    <div class="text-sm mt-1">
                        <span class="font-medium text-gray-900">Date:</span>
                        <span class="text-gray-700">{{ $message->created_at->format('F j, Y \a\t g:i A') }}</span>
                    </div>
                    <div class="mt-3 p-3 bg-white rounded border">
                        <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ $message->content }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Reply form -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Your Reply</h3>
            
            <form method="POST" action="{{ route('messages.store') }}" id="reply-form">
                @csrf
                
                <!-- From Number -->
                <div class="mb-6">
                    <label for="from_number" class="block text-sm font-medium text-gray-700 mb-2">
                        From Number
                    </label>
                    @if($callerIds->count() > 0)
                        <select name="from_number" id="from_number" required
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">Select a caller ID</option>
                            @foreach($callerIds as $callerId)
                                <option value="{{ $callerId->phone_number }}" 
                                        {{ old('from_number', $message->to_number) === $callerId->phone_number ? 'selected' : '' }}>
                                    {{ $callerId->phone_number }}
                                    @if($callerId->description)
                                        - {{ $callerId->description }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">
                                        No Caller IDs Available
                                    </h3>
                                    <div class="mt-2 text-sm text-yellow-700">
                                        <p>You don't have any caller IDs assigned to your account. Please contact an administrator to assign caller IDs to your account.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @error('from_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- To Number (pre-filled, read-only) -->
                <div class="mb-6">
                    <label for="to_number" class="block text-sm font-medium text-gray-700 mb-2">
                        To Number
                    </label>
                    <input type="tel" name="to_number" id="to_number" required readonly
                           value="{{ $message->from_number }}"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-50 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <p class="mt-1 text-xs text-gray-500">Replying to the sender of the original message</p>
                    @error('to_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Message Content -->
                <div class="mb-6">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                        Reply Message
                    </label>
                    <textarea name="content" id="content" rows="4" required
                              maxlength="160"
                              placeholder="Type your reply here..."
                              class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('content') }}</textarea>
                    <div class="mt-1 flex justify-between items-center">
                        <p class="text-xs text-gray-500">GSM-7 character set only. No emojis or special characters.</p>
                        <span id="char-count" class="text-xs text-gray-500">0/160</span>
                    </div>
                    @error('content')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Actions -->
                <div class="flex flex-col sm:flex-row sm:justify-end space-y-3 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('messages.show', $message) }}" 
                       class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    
                    @if($callerIds->count() > 0)
                    <button type="submit" name="action" value="save_draft"
                            class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i>
                        Save Draft
                    </button>
                    
                    <button type="submit" name="action" value="send"
                            class="inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-reply mr-2"></i>
                        Send Reply
                    </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const contentTextarea = document.getElementById('content');
    const charCount = document.getElementById('char-count');
    
    function updateCharCount() {
        const length = contentTextarea.value.length;
        charCount.textContent = length + '/160';
        
        if (length > 160) {
            charCount.classList.add('text-red-600');
            charCount.classList.remove('text-gray-500');
        } else if (length > 140) {
            charCount.classList.add('text-yellow-600');
            charCount.classList.remove('text-gray-500', 'text-red-600');
        } else {
            charCount.classList.add('text-gray-500');
            charCount.classList.remove('text-red-600', 'text-yellow-600');
        }
    }
    
    contentTextarea.addEventListener('input', updateCharCount);
    updateCharCount(); // Initial count
    
    // Form validation
    const form = document.getElementById('reply-form');
    form.addEventListener('submit', function(e) {
        const content = contentTextarea.value;
        if (content.length > 160) {
            e.preventDefault();
            alert('Message content cannot exceed 160 characters.');
            return false;
        }
        
        // Basic GSM-7 validation (simplified)
        const gsm7Pattern = /^[A-Za-z0-9@£$¥èéùìòÇØøÅåΔ_ΦΓΛΩΠΨΣΘΞÆæßÉ !"#¤%&'()*+,\-.\/:;<=>?¡ÄÖÑÜ§¿äöñüà\r\n\f\^{}\\~\[\]|€]*$/;
        if (!gsm7Pattern.test(content)) {
            e.preventDefault();
            alert('Message contains invalid characters. Please use only GSM-7 character set (no emojis or special characters).');
            return false;
        }
    });
});
</script>
@endpush
@endsection
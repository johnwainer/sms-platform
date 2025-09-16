@extends('layouts.app')

@section('title', 'Compose - SMS Platform')
@section('page-title', 'Compose Message')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Send New Message</h1>
            <p class="text-gray-500">Compose and send SMS messages to any mobile number</p>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-gray-50 rounded p-4 mb-6">
            <h4 class="font-semibold text-gray-700 mb-2">Message Guidelines</h4>
            <ul class="text-sm text-gray-600 list-disc list-inside">
                <li>Messages are limited to 1000 characters</li>
                <li>Use international format for phone numbers (e.g., +1234567890)</li>
                <li>You can save messages as drafts and send them later</li>
                <li>All sent messages will appear in your Sent folder</li>
            </ul>
        </div>

        <form method="POST" action="{{ route('messages.store') }}" class="space-y-6">
            @csrf

            <div>
                <label for="caller_id" class="block text-sm font-medium text-gray-700">From (Caller ID)</label>
                <select id="caller_id" name="caller_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Select a caller ID...</option>
                    @foreach($callerIds as $callerId)
                        <option value="{{ $callerId->id }}" {{ old('caller_id') == $callerId->id ? 'selected' : '' }}>
                            {{ $callerId->phone_number }} - {{ $callerId->description }}
                        </option>
                    @endforeach
                </select>
                @if($callerIds->count() === 0)
                    <p class="text-sm text-red-600 mt-1">
                        You need to add a caller ID first. <a href="{{ route('caller-ids.create') }}" class="underline">Add one now</a>
                    </p>
                @endif
            </div>

            <div>
                <label for="to_number" class="block text-sm font-medium text-gray-700">To (Phone Number)</label>
                <input type="tel" id="to_number" name="to_number" value="{{ old('to_number') }}" required placeholder="+1234567890"
                       pattern="^\+?[1-9]\d{1,14}$"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <small class="text-gray-500">Enter phone number in international format</small>
            </div>

            <div>
                <label for="message_body" class="block text-sm font-medium text-gray-700">Message</label>
                <textarea id="message_body" name="message_body" required maxlength="1000" rows="6"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                          placeholder="Type your message here...">{{ old('message_body') }}</textarea>
                <div class="text-right text-sm mt-1">
                    <span id="char-count">0</span>/1000 characters
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <button type="submit" name="action" value="send" class="inline-flex justify-center items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    <i class="fas fa-paper-plane mr-2"></i> Send Message
                </button>
                <button type="submit" name="action" value="draft" class="inline-flex justify-center items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                    <i class="fas fa-file-alt mr-2"></i> Save as Draft
                </button>
                <a href="{{ route('messages.index') }}" class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Messages
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const messageBody = document.getElementById('message_body');
        const charCount = document.getElementById('char-count');

        function updateCharCount() {
            const count = messageBody.value.length;
            charCount.textContent = count;
        }

        messageBody.addEventListener('input', updateCharCount);
        updateCharCount();

        const phoneInput = document.getElementById('to_number');
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value && !value.startsWith('+')) {
                value = '+' + value;
            }
            e.target.value = value;
        });
    });
</script>
@endpush
@endsection

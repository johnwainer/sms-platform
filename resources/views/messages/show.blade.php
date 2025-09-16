@extends('layouts.app')

@section('title', 'Message - SMS Platform')
@section('page-title', 'Message Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-lg">
        <!-- Header -->
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Message Details
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        {{ $message->formatted_date }} at {{ $message->formatted_time }}
                    </p>
                </div>
                
                <div class="flex items-center space-x-2">
                    <!-- Status badge -->
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        @if($message->status === 'draft') bg-yellow-100 text-yellow-800
                        @elseif($message->status === 'sent') bg-green-100 text-green-800
                        @elseif($message->status === 'delivered') bg-green-100 text-green-800
                        @elseif($message->status === 'failed') bg-red-100 text-red-800
                        @else bg-blue-100 text-blue-800 @endif">
                        @if($message->status === 'delivered')
                            <i class="fas fa-check-double mr-1"></i>
                        @elseif($message->status === 'sent')
                            <i class="fas fa-paper-plane mr-1"></i>
                        @elseif($message->status === 'failed')
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                        @elseif($message->status === 'draft')
                            <i class="fas fa-file-alt mr-1"></i>
                        @else
                            <i class="fas fa-envelope mr-1"></i>
                        @endif
                        {{ ucfirst($message->status) }}
                    </span>
                    
                    <!-- Folder badge -->
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        {{ ucfirst($message->folder) }}
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Message info -->
        <div class="px-4 py-5 sm:p-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">From</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $message->from_number }}</dd>
                </div>
                
                <div>
                    <dt class="text-sm font-medium text-gray-500">To</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $message->to_number }}</dd>
                </div>
                
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date & Time</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $message->created_at->format('F j, Y \a\t g:i A') }}
                    </dd>
                </div>
                
                <div>
                    <dt class="text-sm font-medium text-gray-500">Character Count</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $message->character_count }}/160</dd>
                </div>
                
                @if($message->sent_at)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Sent At</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $message->sent_at->format('F j, Y \a\t g:i A') }}
                    </dd>
                </div>
                @endif
                
                @if($message->delivered_at)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Delivered At</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $message->delivered_at->format('F j, Y \a\t g:i A') }}
                    </dd>
                </div>
                @endif
                
                @if($message->external_id)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Message ID</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $message->external_id }}</dd>
                </div>
                @endif
            </dl>
        </div>
        
        <!-- Message content -->
        <div class="px-4 py-5 sm:p-6 border-t border-gray-200">
            <h4 class="text-sm font-medium text-gray-500 mb-3">Message Content</h4>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ $message->content }}</p>
            </div>
        </div>

        <!-- Actions -->
        <div class="px-4 py-4 sm:px-6 border-t border-gray-200 flex flex-col sm:flex-row sm:justify-between space-y-3 sm:space-y-0">
            <div class="flex space-x-3">
                <a href="{{ route('messages.folder', $message->folder) }}"
                   class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to {{ ucfirst($message->folder) }}
                </a>
            </div>
            
            <div class="flex space-x-3">
                @if($message->folder === 'inbox')
                <a href="{{ route('messages.create') }}?reply_to={{ $message->id }}"
                   class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <i class="fas fa-reply mr-2"></i>
                    Reply
                </a>
                @endif
                
                @if($message->status === 'draft')
                <a href="{{ route('messages.edit', $message) }}"
                   class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Draft
                </a>
                @endif
                
                @if($message->folder !== 'trash')
                <form method="POST" action="{{ route('messages.destroy', $message) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Move this message to trash?')"
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <i class="fas fa-trash mr-2"></i>
                        Delete
                    </button>
                </form>
                @else
                <form method="POST" action="{{ route('messages.destroy', $message) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Permanently delete this message? This action cannot be undone.')"
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <i class="fas fa-times mr-2"></i>
                        Delete Permanently
                    </button>
                </form>
                @endif
            </div>
        </div>
        
        <!-- Metadata (for debugging/admin) -->
        @if($message->metadata && auth()->user()->isAdmin())
        <div class="px-4 py-5 sm:p-6 border-t border-gray-200">
            <h4 class="text-sm font-medium text-gray-500 mb-3">Technical Details (Admin Only)</h4>
            <div class="bg-gray-50 rounded-lg p-4">
                <pre class="text-xs text-gray-700 whitespace-pre-wrap">{{ json_encode($message->metadata, JSON_PRETTY_PRINT) }}</pre>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', ucfirst($folder) . ' - SMS Platform')
@section('page-title', ucfirst($folder))

@section('content')
<div class="space-y-6">
    <!-- Header with actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h3 class="text-lg leading-6 font-medium text-gray-900">
                {{ ucfirst($folder) }} Messages
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                {{ $messages->total() }} message{{ $messages->total() !== 1 ? 's' : '' }}
            </p>
        </div>
        
        <div class="mt-4 sm:mt-0 flex space-x-3">
            @if($folder === 'trash' && $messages->total() > 0)
            <form method="POST" action="{{ route('messages.empty-trash') }}" class="inline">
                @csrf
                <button type="submit" 
                        onclick="return confirm('Are you sure you want to permanently delete all messages in trash?')"
                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    <i class="fas fa-trash mr-2"></i>
                    Empty Trash
                </button>
            </form>
            @endif
            
            <a href="{{ route('compose') }}" 
               class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="fas fa-edit mr-2"></i>
                Compose
            </a>
        </div>
    </div>
    
    @if($messages->count() > 0)
    <!-- Messages list -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @foreach($messages as $message)
            <li class="hover:bg-gray-50">
                <div class="px-4 py-4 flex items-center justify-between">
                    <div class="flex items-center min-w-0 flex-1">
                        <!-- Status indicator -->
                        <div class="flex-shrink-0 mr-3">
                            @if($message->status === 'draft')
                                <i class="fas fa-file-alt text-yellow-500"></i>
                            @elseif($message->status === 'sent')
                                <i class="fas fa-paper-plane text-green-500"></i>
                            @elseif($message->status === 'delivered')
                                <i class="fas fa-check-double text-green-600"></i>
                            @elseif($message->status === 'failed')
                                <i class="fas fa-exclamation-triangle text-red-500"></i>
                            @else
                                <i class="fas fa-envelope text-blue-500"></i>
                            @endif
                        </div>
                        
                        <!-- Message info -->
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    @if($folder === 'sent' || $folder === 'drafts')
                                        To: {{ $message->to_number }}
                                    @else
                                        From: {{ $message->from_number }}
                                    @endif
                                </p>
                                <div class="ml-2 flex-shrink-0 flex items-center space-x-2">
                                    <span class="text-xs text-gray-500">
                                        {{ $message->formatted_date }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        {{ $message->formatted_time }}
                                    </span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-500 truncate mt-1">
                                {{ Str::limit($message->content, 80) }}
                            </p>
                            <div class="mt-1 flex items-center space-x-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ $message->character_count }}/160
                                </span>
                                @if($message->status !== 'draft')
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium 
                                    @if($message->status === 'sent') bg-green-100 text-green-800
                                    @elseif($message->status === 'delivered') bg-green-100 text-green-800
                                    @elseif($message->status === 'failed') bg-red-100 text-red-800
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ ucfirst($message->status) }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="ml-4 flex-shrink-0 flex items-center space-x-2">
                        <a href="{{ route('messages.show', $message) }}" 
                           class="text-blue-600 hover:text-blue-500" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        
                        @if($message->folder === 'inbox')
                        <a href="{{ route('messages.reply', $message) }}" 
                           class="text-green-600 hover:text-green-500" title="Reply">
                            <i class="fas fa-reply"></i>
                        </a>
                        @endif
                        
                        @if($message->isDraft())
                        <a href="{{ route('messages.edit', $message) }}" 
                           class="text-yellow-600 hover:text-yellow-500" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        @endif
                        
                        @if($folder !== 'trash')
                        <form method="POST" action="{{ route('messages.delete', $message) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Move this message to trash?')"
                                    class="text-red-600 hover:text-red-500" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @else
                        <form method="POST" action="{{ route('messages.destroy', $message) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Permanently delete this message?')"
                                    class="text-red-600 hover:text-red-500" title="Delete Permanently">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
    
    <!-- Pagination -->
    @if($messages->hasPages())
    <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
        {{ $messages->links() }}
    </div>
    @endif
    
    @else
    <!-- Empty state -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6 text-center">
            @if($folder === 'inbox')
                <i class="fas fa-inbox text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No messages in inbox</h3>
                <p class="text-gray-500">You haven't received any messages yet.</p>
            @elseif($folder === 'sent')
                <i class="fas fa-paper-plane text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No sent messages</h3>
                <p class="text-gray-500 mb-4">You haven't sent any messages yet.</p>
                <a href="{{ route('compose') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                    <i class="fas fa-edit mr-2"></i>
                    Send your first message
                </a>
            @elseif($folder === 'drafts')
                <i class="fas fa-file-alt text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No draft messages</h3>
                <p class="text-gray-500 mb-4">You don't have any saved drafts.</p>
                <a href="{{ route('compose') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                    <i class="fas fa-edit mr-2"></i>
                    Create a draft
                </a>
            @else
                <i class="fas fa-trash text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Trash is empty</h3>
                <p class="text-gray-500">No deleted messages.</p>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
@extends('admin.layouts.app')

@section('content')
<div class="p-6">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.notifications.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Notification Details</h1>
    </div>

    <div class="max-w-4xl">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Notification #{{ $notification->id }}</h3>
            </div>
            
            <div class="p-6 space-y-6">
                <!-- Basic Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                        <span class="inline-flex px-2 py-1 text-sm font-semibold rounded-full 
                            {{ $notification->type == 'session_reminder' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $notification->type == 'feedback_request' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $notification->type == 'motivation' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $notification->type == 'exercise_tip' ? 'bg-purple-100 text-purple-800' : '' }}
                            {{ $notification->type == 'achievement' ? 'bg-indigo-100 text-indigo-800' : '' }}
                            {{ $notification->type == 'system_update' ? 'bg-gray-100 text-gray-800' : '' }}">
                            {{ ucfirst(str_replace('_', ' ', $notification->type)) }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <span class="inline-flex px-2 py-1 text-sm font-semibold rounded-full 
                            {{ $notification->status == 'unread' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $notification->status == 'read' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $notification->status == 'pending' ? 'bg-orange-100 text-orange-800' : '' }}
                            {{ $notification->status == 'sent' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $notification->status == 'failed' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst($notification->status) }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Channel</label>
                        <span class="inline-flex px-2 py-1 text-sm font-semibold rounded-full 
                            {{ $notification->channel == 'whatsapp' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $notification->channel == 'email' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $notification->channel == 'in_app' ? 'bg-purple-100 text-purple-800' : '' }}">
                            {{ ucfirst($notification->channel) }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Created</label>
                        <p class="text-sm text-gray-900">{{ $notification->created_at->format('M d, Y H:i:s') }}</p>
                    </div>
                </div>
                
                <!-- Recipient -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recipient</label>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 font-medium">{{ substr($notification->user->name ?? 'N/A', 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $notification->user->name ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500">{{ $notification->user->phone ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500">Goal: {{ ucfirst($notification->user->goal ?? 'Not set') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Content -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                    <p class="text-lg font-medium text-gray-900">{{ $notification->title }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-900 whitespace-pre-wrap">{{ $notification->message }}</p>
                    </div>
                </div>
                
                <!-- Timestamps -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Created At</label>
                        <p class="text-sm text-gray-900">{{ $notification->created_at->format('M d, Y H:i:s') }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sent At</label>
                        <p class="text-sm text-gray-900">
                            {{ $notification->sent_at ? $notification->sent_at->format('M d, Y H:i:s') : 'Not sent yet' }}
                        </p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Read At</label>
                        <p class="text-sm text-gray-900">
                            {{ $notification->read_at ? $notification->read_at->format('M d, Y H:i:s') : 'Not read yet' }}
                        </p>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="flex space-x-4 pt-4 border-t border-gray-200">
                    @if($notification->status == 'unread')
                    <form method="POST" action="{{ route('admin.notifications.mark-read', $notification) }}">
                        @csrf
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                            Mark as Read
                        </button>
                    </form>
                    @endif
                    
                    @if($notification->status == 'failed')
                    <form method="POST" action="{{ route('admin.notifications.retry', $notification) }}">
                        @csrf
                        <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg">
                            Retry Sending
                        </button>
                    </form>
                    @endif
                    
                    <form method="POST" action="{{ route('admin.notifications.destroy', $notification) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg" 
                                onclick="return confirm('Are you sure you want to delete this notification?')">
                            Delete
                        </button>
                    </form>
                    
                    <a href="{{ route('admin.notifications.index') }}" 
                       class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">
                        Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
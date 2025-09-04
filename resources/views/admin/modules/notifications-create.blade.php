@extends('admin.layouts.app')

@section('content')
<div class="p-6">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.notifications.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Send Notification</h1>
    </div>

    <div class="max-w-4xl">
        <form method="POST" action="{{ route('admin.notifications.store') }}" class="space-y-6">
            @csrf
            
            <!-- Recipients -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Recipients</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Users</label>
                        <div class="max-h-60 overflow-y-auto border border-gray-300 rounded-lg p-4">
                            @foreach($users as $user)
                            <label class="flex items-center mb-3">
                                <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" 
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-3 text-sm text-gray-900">
                                    {{ $user->name }} ({{ $user->phone }}) - {{ ucfirst($user->goal ?? 'No goal') }}
                                </span>
                            </label>
                            @endforeach
                        </div>
                        @error('user_ids')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center space-x-4">
                        <button type="button" id="select-all-users" class="text-blue-600 hover:text-blue-800 text-sm">
                            Select All
                        </button>
                        <button type="button" id="deselect-all-users" class="text-gray-600 hover:text-gray-800 text-sm">
                            Deselect All
                        </button>
                    </div>
                </div>
            </div>

            <!-- Notification Details -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Notification Details</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                        <select name="type" id="type" required 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Type</option>
                            <option value="session_reminder">Session Reminder</option>
                            <option value="feedback_request">Feedback Request</option>
                            <option value="motivation">Motivation</option>
                            <option value="exercise_tip">Exercise Tip</option>
                            <option value="achievement">Achievement</option>
                            <option value="system_update">System Update</option>
                            <option value="custom">Custom Message</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="channel" class="block text-sm font-medium text-gray-700 mb-2">Channel</label>
                        <select name="channel" id="channel" required 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Channel</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="email">Email</option>
                            <option value="in_app">In-App</option>
                        </select>
                        @error('channel')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                    <input type="text" name="title" id="title" required maxlength="255"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter notification title">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6">
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                    <textarea name="message" id="message" rows="4" required maxlength="1000"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Enter notification message"></textarea>
                    <div class="mt-1 flex justify-between text-sm text-gray-500">
                        <span>Maximum 1000 characters</span>
                        <span id="char-count">0/1000</span>
                    </div>
                    @error('message')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6">
                    <label for="scheduled_at" class="block text-sm font-medium text-gray-700 mb-2">Schedule (Optional)</label>
                    <input type="datetime-local" name="scheduled_at" id="scheduled_at"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           min="{{ now()->addMinutes(5)->format('Y-m-d\TH:i') }}">
                    <p class="mt-1 text-sm text-gray-500">Leave empty to send immediately</p>
                    @error('scheduled_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Preview -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Preview</h3>
                
                <div id="preview" class="hidden">
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                        <div class="flex items-center mb-2">
                            <span class="text-sm font-medium text-gray-600">Type:</span>
                            <span id="preview-type" class="ml-2 text-sm text-gray-900"></span>
                        </div>
                        <div class="flex items-center mb-2">
                            <span class="text-sm font-medium text-gray-600">Channel:</span>
                            <span id="preview-channel" class="ml-2 text-sm text-gray-900"></span>
                        </div>
                        <div class="mb-2">
                            <span class="text-sm font-medium text-gray-600">Title:</span>
                            <div id="preview-title" class="mt-1 text-sm text-gray-900 font-medium"></div>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-600">Message:</span>
                            <div id="preview-message" class="mt-1 text-sm text-gray-900"></div>
                        </div>
                    </div>
                </div>
                
                <div id="no-preview" class="text-gray-500 text-sm">
                    Fill in the form above to see a preview
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.notifications.index') }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg">
                    Cancel
                </a>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                    Send Notification
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Character counter
document.getElementById('message').addEventListener('input', function() {
    const count = this.value.length;
    document.getElementById('char-count').textContent = count + '/1000';
});

// Preview functionality
function updatePreview() {
    const type = document.getElementById('type').value;
    const channel = document.getElementById('channel').value;
    const title = document.getElementById('title').value;
    const message = document.getElementById('message').value;

    if (type && channel && title && message) {
        document.getElementById('preview').classList.remove('hidden');
        document.getElementById('no-preview').classList.add('hidden');
        
        document.getElementById('preview-type').textContent = type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
        document.getElementById('preview-channel').textContent = channel.charAt(0).toUpperCase() + channel.slice(1);
        document.getElementById('preview-title').textContent = title;
        document.getElementById('preview-message').textContent = message;
    } else {
        document.getElementById('preview').classList.add('hidden');
        document.getElementById('no-preview').classList.remove('hidden');
    }
}

document.getElementById('type').addEventListener('change', updatePreview);
document.getElementById('channel').addEventListener('change', updatePreview);
document.getElementById('title').addEventListener('input', updatePreview);
document.getElementById('message').addEventListener('input', updatePreview);

// Select all/none functionality
document.getElementById('select-all-users').addEventListener('click', function() {
    document.querySelectorAll('input[name="user_ids[]"]').forEach(checkbox => {
        checkbox.checked = true;
    });
});

document.getElementById('deselect-all-users').addEventListener('click', function() {
    document.querySelectorAll('input[name="user_ids[]"]').forEach(checkbox => {
        checkbox.checked = false;
    });
});
</script>
@endsection 
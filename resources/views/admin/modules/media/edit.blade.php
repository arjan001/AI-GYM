@extends('admin.layouts.app')

@section('title', 'Edit Media')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-white">Edit Media</h1>
        <a href="{{ route('admin.media.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Media
        </a>
    </div>

    <div class="bg-gray-800 rounded-lg p-6">
        <form action="{{ route('admin.media.update', $media->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Media Preview -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Current Media</label>
                    <div class="bg-gray-700 rounded-lg p-4">
                        @if($media->type === 'image')
                            <img src="{{ asset('storage/' . $media->url) }}" alt="Media preview" class="w-full h-48 object-cover rounded">
                        @else
                            <video controls class="w-full h-48 rounded">
                                <source src="{{ asset('storage/' . $media->url) }}" type="{{ $media->mime_type }}">
                                Your browser does not support the video tag.
                            </video>
                        @endif
                        <div class="mt-2 text-sm text-gray-400">
                            <p><strong>Type:</strong> {{ ucfirst($media->type) }}</p>
                            <p><strong>Size:</strong> {{ number_format($media->size_bytes / 1024, 2) }} KB</p>
                            <p><strong>MIME:</strong> {{ $media->mime_type }}</p>
                            @if($media->duration_sec)
                                <p><strong>Duration:</strong> {{ $media->duration_sec }}s</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Edit Form -->
                <div>
                    <div class="mb-4">
                        <label for="exercise_id" class="block text-sm font-medium text-gray-300 mb-2">Exercise</label>
                        <select name="exercise_id" id="exercise_id" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach(\App\Models\Exercise::all() as $exercise)
                                <option value="{{ $exercise->id }}" {{ $media->exercise_id == $exercise->id ? 'selected' : '' }}>
                                    {{ $exercise->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('exercise_id')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="type" class="block text-sm font-medium text-gray-300 mb-2">Media Type</label>
                        <select name="type" id="type" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="image" {{ $media->type === 'image' ? 'selected' : '' }}>Image</option>
                            <option value="video" {{ $media->type === 'video' ? 'selected' : '' }}>Video</option>
                        </select>
                        @error('type')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Upload Date</label>
                        <p class="text-gray-400">{{ $media->created_at->format('M d, Y H:i') }}</p>
                    </div>

                    <div class="flex space-x-3">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                            <i class="fas fa-save mr-2"></i>Update Media
                        </button>
                        <a href="{{ route('admin.media.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition-colors">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection 
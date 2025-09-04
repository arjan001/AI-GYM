@extends('admin.layouts.app')

@section('title', 'Media Management - Gym Coach Admin')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Media Management</h1>
        <p class="text-gray-300">Manage exercise media, user selfies, and file uploads</p>
    </div>

    <!-- Media Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-500 rounded-lg">
                    <i class="fas fa-images text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-blue-100 text-sm">Total Images</p>
                    <p class="text-white text-2xl font-bold">{{ number_format($stats['images'] ?? 0) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-500 rounded-lg">
                    <i class="fas fa-video text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-purple-100 text-sm">Total Videos</p>
                    <p class="text-white text-2xl font-bold">{{ number_format($stats['videos'] ?? 0) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-500 rounded-lg">
                    <i class="fas fa-camera text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-green-100 text-sm">User Selfies</p>
                    <p class="text-white text-2xl font-bold">{{ number_format($stats['selfies'] ?? 0) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-orange-500 rounded-lg">
                    <i class="fas fa-hdd text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-orange-100 text-sm">Storage Used</p>
                    <p class="text-white text-2xl font-bold">
                        @php
                            $bytes = (int)($stats['storage_bytes'] ?? 0);
                            $units = ['B','KB','MB','GB','TB'];
                            $pow = $bytes > 0 ? floor(log($bytes, 1024)) : 0;
                            $pow = min($pow, count($units) - 1);
                            $val = $bytes > 0 ? $bytes / pow(1024, $pow) : 0;
                        @endphp
                        {{ number_format($val, $pow > 1 ? 1 : 0) }} {{ $units[$pow] }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Media Tabs -->
    <div class="bg-gray-800 rounded-xl p-6 mb-6">
        <div class="flex space-x-1 mb-6">
            <button class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium" onclick="showMediaTab('exercise')">Exercise Media</button>
            <button class="px-4 py-2 rounded-lg bg-gray-700 text-gray-300 font-medium hover:bg-gray-600" onclick="showMediaTab('selfies')">User Selfies</button>
            <button class="px-4 py-2 rounded-lg bg-gray-700 text-gray-300 font-medium hover:bg-gray-600" onclick="showMediaTab('uploads')">File Uploads</button>
        </div>

        <!-- Exercise Media Tab -->
        <div id="exercise-media-tab" class="media-tab-content">
            <!-- Search and Filters -->
            <div class="flex flex-col md:flex-row gap-4 mb-6">
                <div class="flex-1">
                    <input type="text" placeholder="Search exercises..." class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white placeholder-gray-400">
                </div>
                <select class="bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white">
                    <option>All Body Regions</option>
                    <option>Upper Body</option>
                    <option>Lower Body</option>
                    <option>Core</option>
                    <option>Full Body</option>
                </select>
                <select class="bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white">
                    <option>All Types</option>
                    <option>Images</option>
                    <option>Videos</option>
                </select>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                    <i class="fas fa-plus mr-2"></i>Add Media
                </button>
            </div>

            <!-- Exercise Media Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($media as $item)
                <div class="bg-gray-700 rounded-lg overflow-hidden">
                    <div class="relative">
                        @php $isVideo = ($item->type ?? '') === 'video'; @endphp
                        <img src="{{ $item->thumb_url ?: asset('storage/' . $item->url) }}" alt="{{ $item->exercise->name ?? 'Media' }}" class="w-full h-48 object-cover">
                        <div class="absolute top-2 right-2">
                            <span class="{{ $isVideo ? 'bg-purple-600' : 'bg-blue-600' }} text-white text-xs px-2 py-1 rounded">{{ $isVideo ? 'Video' : 'Image' }}</span>
                        </div>
                        @if($isVideo)
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="bg-black bg-opacity-50 rounded-full p-3">
                                <i class="fas fa-play text-white text-xl"></i>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="text-white font-semibold mb-2">{{ $item->exercise->name ?? 'Exercise' }}</h3>
                        <p class="text-gray-300 text-sm mb-3">{{ $item->exercise->body_region ?? '—' }} • {{ $item->type }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-xs">{{ $item->created_at?->diffForHumans() }}</span>
                            <div class="flex space-x-2">
                                @if(Route::has('admin.media.edit'))
                                <a href="{{ route('admin.media.edit', $item->id) }}" class="text-blue-400 hover:text-blue-300"><i class="fas fa-edit"></i></a>
                                @endif
                                @if(Route::has('admin.media.destroy'))
                                <form method="POST" action="{{ route('admin.media.destroy', $item->id) }}" onsubmit="return confirm('Delete this media?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-4 text-center text-gray-400">No media found.</div>
                @endforelse
            </div>
            <div class="mt-6">{{ $media->links() }}</div>
        </div>

        <!-- User Selfies Tab -->
        <div id="selfies-tab" class="media-tab-content hidden">
            <!-- Search and Filters -->
            <div class="flex flex-col md:flex-row gap-4 mb-6">
                <div class="flex-1">
                    <input type="text" placeholder="Search users..." class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white placeholder-gray-400">
                </div>
                <select class="bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white">
                    <option>All Status</option>
                    <option>Processed</option>
                    <option>Pending</option>
                    <option>Failed</option>
                </select>
                <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium">
                    <i class="fas fa-sync mr-2"></i>Process All
                </button>
            </div>

            <!-- Selfies Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($selfies as $s)
                <div class="bg-gray-700 rounded-lg overflow-hidden">
                    <div class="relative">
                        <img src="{{ $s->processed_url ?: $s->url }}" alt="Selfie" class="w-full h-48 object-cover">
                        <div class="absolute top-2 right-2">
                            <span class="{{ $s->processed_url ? 'bg-green-600' : 'bg-yellow-600' }} text-white text-xs px-2 py-1 rounded">{{ $s->processed_url ? 'Processed' : 'Pending' }}</span>
                        </div>
                        <div class="absolute bottom-2 left-2">
                            <span class="bg-blue-600 text-white text-xs px-2 py-1 rounded">{{ $s->user->name ?? $s->user->username ?? ('User #'.$s->user_id) }}</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-white font-semibold mb-2">Selfie</h3>
                        <p class="text-gray-300 text-sm mb-3">Uploaded {{ $s->created_at?->diffForHumans() }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-xs">ID {{ $s->id }}</span>
                            <div class="flex space-x-2">
                                <a href="{{ $s->processed_url ?: $s->url }}" target="_blank" class="text-blue-400 hover:text-blue-300"><i class="fas fa-eye"></i></a>
                                @if(Route::has('admin.media.selfie.destroy'))
                                <form method="POST" action="{{ route('admin.media.selfie.destroy', $s->id) }}" onsubmit="return confirm('Delete this selfie?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-4 text-center text-gray-400">No selfies found.</div>
                @endforelse
            </div>
            <div class="mt-6">{{ $selfies->links() }}</div>
        </div>

        <!-- File Uploads Tab -->
        <div id="uploads-tab" class="media-tab-content hidden">
            <!-- Upload Area -->
            <div class="border-2 border-dashed border-gray-600 rounded-lg p-8 text-center mb-6">
                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-white text-lg font-semibold mb-2">Upload Files</h3>
                <p class="text-gray-400 mb-4">Drag and drop files here or click to browse</p>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                    Choose Files
                </button>
                <p class="text-gray-500 text-sm mt-2">Supports: JPG, PNG, MP4, MOV (Max 10MB)</p>
            </div>

            <!-- Upload History -->
            <div class="bg-gray-700 rounded-lg p-6">
                <h3 class="text-white text-lg font-semibold mb-4">Recent Uploads</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-image text-blue-400 mr-3"></i>
                            <div>
                                <p class="text-white font-medium">{{ $item->filename ?? basename($item->url) }}</p>
                                <p class="text-gray-300 text-sm">Uploaded 2 hours ago</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-400 text-sm">2.1 MB</span>
                            <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">Success</span>
                            <button class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-video text-purple-400 mr-3"></i>
                            <div>
                                <p class="text-white font-medium">workout_video.mp4</p>
                                <p class="text-gray-300 text-sm">Uploaded 1 day ago</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-400 text-sm">15.3 MB</span>
                            <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">Success</span>
                            <button class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-file text-gray-400 mr-3"></i>
                            <div>
                                <p class="text-white font-medium">document.pdf</p>
                                <p class="text-gray-300 text-sm">Uploaded 3 days ago</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-400 text-sm">1.2 MB</span>
                            <span class="bg-red-600 text-white text-xs px-2 py-1 rounded">Failed</span>
                            <button class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showMediaTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.media-tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('[onclick^="showMediaTab"]').forEach(btn => {
        btn.classList.remove('bg-blue-600', 'text-white');
        btn.classList.add('bg-gray-700', 'text-gray-300');
    });
    
    // Show selected tab
    document.getElementById(tabName + '-tab').classList.remove('hidden');
    
    // Add active class to clicked button
    event.target.classList.remove('bg-gray-700', 'text-gray-300');
    event.target.classList.add('bg-blue-600', 'text-white');
}
</script>
@endsection 
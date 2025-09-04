@extends('admin.layouts.app')

@section('title', 'Exercises')
@section('page-title', 'Exercises Management')
@section('page-description', 'Manage exercise library and media content')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-white">Exercises</h1>
            <p class="text-gray-400">Manage your exercise library and media content</p>
        </div>
        
        <div class="flex space-x-3">
            <button class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg flex items-center space-x-2 transition-colors">
                <i class="fas fa-upload text-gray-300"></i>
                <span class="text-gray-300">Bulk Upload</span>
            </button>
            
            <a href="{{ route('admin.exercises.create') }}" class="btn-primary px-4 py-2 rounded-lg flex items-center space-x-2">
                <i class="fas fa-plus text-white"></i>
                <span class="text-white">Add Exercise</span>
            </a>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card rounded-xl p-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <div class="relative">
                    <input type="text" placeholder="Search exercises..." class="w-full pl-10 pr-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-neon-blue">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            
            <!-- Body Region Filter -->
            <div>
                <select class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-neon-blue">
                    <option value="">All Regions</option>
                    <option value="upper_body">Upper Body</option>
                    <option value="lower_body">Lower Body</option>
                    <option value="core">Core</option>
                    <option value="full_body">Full Body</option>
                </select>
            </div>
            
            <!-- Equipment Filter -->
            <div>
                <select class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-neon-blue">
                    <option value="">All Equipment</option>
                    <option value="bodyweight">Bodyweight</option>
                    <option value="dumbbells">Dumbbells</option>
                    <option value="barbell">Barbell</option>
                    <option value="resistance_band">Resistance Band</option>
                </select>
            </div>
            
            <!-- Level Filter -->
            <div>
                <select class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-neon-blue">
                    <option value="">All Levels</option>
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Exercise Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <!-- Exercise Card 1 -->
        <div class="card rounded-xl overflow-hidden group hover:scale-105 transition-transform duration-300">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=250&fit=crop" alt="Push-up" class="w-full h-48 object-cover">
                <div class="absolute top-3 right-3">
                    <span class="px-2 py-1 text-xs bg-neon-green/20 text-neon-green rounded-full">Beginner</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="flex space-x-2">
                        <button class="w-8 h-8 bg-neon-blue/80 hover:bg-neon-blue rounded-full flex items-center justify-center">
                            <i class="fas fa-play text-white text-xs"></i>
                        </button>
                        <button class="w-8 h-8 bg-neon-green/80 hover:bg-neon-green rounded-full flex items-center justify-center">
                            <i class="fas fa-edit text-white text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <h3 class="text-lg font-semibold text-white mb-2">Push-up</h3>
                <p class="text-sm text-gray-400 mb-3">Classic upper body exercise targeting chest, shoulders, and triceps</p>
                
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="px-2 py-1 text-xs bg-neon-blue/20 text-neon-blue rounded-full">Upper Body</span>
                    <span class="px-2 py-1 text-xs bg-neon-purple/20 text-neon-purple rounded-full">Bodyweight</span>
                </div>
                
                <div class="flex items-center justify-between text-sm text-gray-400">
                    <span><i class="fas fa-image mr-1"></i> 3 images</span>
                    <span><i class="fas fa-video mr-1"></i> 1 video</span>
                </div>
            </div>
        </div>

        <!-- Exercise Card 2 -->
        <div class="card rounded-xl overflow-hidden group hover:scale-105 transition-transform duration-300">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=250&fit=crop" alt="Squat" class="w-full h-48 object-cover">
                <div class="absolute top-3 right-3">
                    <span class="px-2 py-1 text-xs bg-neon-orange/20 text-neon-orange rounded-full">Intermediate</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="flex space-x-2">
                        <button class="w-8 h-8 bg-neon-blue/80 hover:bg-neon-blue rounded-full flex items-center justify-center">
                            <i class="fas fa-play text-white text-xs"></i>
                        </button>
                        <button class="w-8 h-8 bg-neon-green/80 hover:bg-neon-green rounded-full flex items-center justify-center">
                            <i class="fas fa-edit text-white text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <h3 class="text-lg font-semibold text-white mb-2">Squat</h3>
                <p class="text-sm text-gray-400 mb-3">Fundamental lower body exercise for strength and mobility</p>
                
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="px-2 py-1 text-xs bg-neon-green/20 text-neon-green rounded-full">Lower Body</span>
                    <span class="px-2 py-1 text-xs bg-neon-purple/20 text-neon-purple rounded-full">Bodyweight</span>
                </div>
                
                <div class="flex items-center justify-between text-sm text-gray-400">
                    <span><i class="fas fa-image mr-1"></i> 4 images</span>
                    <span><i class="fas fa-video mr-1"></i> 2 videos</span>
                </div>
            </div>
        </div>

        <!-- Exercise Card 3 -->
        <div class="card rounded-xl overflow-hidden group hover:scale-105 transition-transform duration-300">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=250&fit=crop" alt="Plank" class="w-full h-48 object-cover">
                <div class="absolute top-3 right-3">
                    <span class="px-2 py-1 text-xs bg-neon-green/20 text-neon-green rounded-full">Beginner</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="flex space-x-2">
                        <button class="w-8 h-8 bg-neon-blue/80 hover:bg-neon-blue rounded-full flex items-center justify-center">
                            <i class="fas fa-play text-white text-xs"></i>
                        </button>
                        <button class="w-8 h-8 bg-neon-green/80 hover:bg-neon-green rounded-full flex items-center justify-center">
                            <i class="fas fa-edit text-white text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <h3 class="text-lg font-semibold text-white mb-2">Plank</h3>
                <p class="text-sm text-gray-400 mb-3">Core stability exercise for abdominal strength</p>
                
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="px-2 py-1 text-xs bg-neon-pink/20 text-neon-pink rounded-full">Core</span>
                    <span class="px-2 py-1 text-xs bg-neon-purple/20 text-neon-purple rounded-full">Bodyweight</span>
                </div>
                
                <div class="flex items-center justify-between text-sm text-gray-400">
                    <span><i class="fas fa-image mr-1"></i> 2 images</span>
                    <span><i class="fas fa-video mr-1"></i> 1 video</span>
                </div>
            </div>
        </div>

        <!-- Exercise Card 4 -->
        <div class="card rounded-xl overflow-hidden group hover:scale-105 transition-transform duration-300">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=250&fit=crop" alt="Deadlift" class="w-full h-48 object-cover">
                <div class="absolute top-3 right-3">
                    <span class="px-2 py-1 text-xs bg-neon-pink/20 text-neon-pink rounded-full">Advanced</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="flex space-x-2">
                        <button class="w-8 h-8 bg-neon-blue/80 hover:bg-neon-blue rounded-full flex items-center justify-center">
                            <i class="fas fa-play text-white text-xs"></i>
                        </button>
                        <button class="w-8 h-8 bg-neon-green/80 hover:bg-neon-green rounded-full flex items-center justify-center">
                            <i class="fas fa-edit text-white text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <h3 class="text-lg font-semibold text-white mb-2">Deadlift</h3>
                <p class="text-sm text-gray-400 mb-3">Compound exercise for posterior chain development</p>
                
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="px-2 py-1 text-xs bg-neon-blue/20 text-neon-blue rounded-full">Full Body</span>
                    <span class="px-2 py-1 text-xs bg-neon-orange/20 text-neon-orange rounded-full">Barbell</span>
                </div>
                
                <div class="flex items-center justify-between text-sm text-gray-400">
                    <span><i class="fas fa-image mr-1"></i> 5 images</span>
                    <span><i class="fas fa-video mr-1"></i> 3 videos</span>
                </div>
            </div>
        </div>

        <!-- Exercise Card 5 -->
        <div class="card rounded-xl overflow-hidden group hover:scale-105 transition-transform duration-300">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=250&fit=crop" alt="Pull-up" class="w-full h-48 object-cover">
                <div class="absolute top-3 right-3">
                    <span class="px-2 py-1 text-xs bg-neon-orange/20 text-neon-orange rounded-full">Intermediate</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="flex space-x-2">
                        <button class="w-8 h-8 bg-neon-blue/80 hover:bg-neon-blue rounded-full flex items-center justify-center">
                            <i class="fas fa-play text-white text-xs"></i>
                        </button>
                        <button class="w-8 h-8 bg-neon-green/80 hover:bg-neon-green rounded-full flex items-center justify-center">
                            <i class="fas fa-edit text-white text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <h3 class="text-lg font-semibold text-white mb-2">Pull-up</h3>
                <p class="text-sm text-gray-400 mb-3">Upper body pulling exercise for back strength</p>
                
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="px-2 py-1 text-xs bg-neon-blue/20 text-neon-blue rounded-full">Upper Body</span>
                    <span class="px-2 py-1 text-xs bg-neon-purple/20 text-neon-purple rounded-full">Bodyweight</span>
                </div>
                
                <div class="flex items-center justify-between text-sm text-gray-400">
                    <span><i class="fas fa-image mr-1"></i> 3 images</span>
                    <span><i class="fas fa-video mr-1"></i> 2 videos</span>
                </div>
            </div>
        </div>

        <!-- Exercise Card 6 -->
        <div class="card rounded-xl overflow-hidden group hover:scale-105 transition-transform duration-300">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=250&fit=crop" alt="Lunges" class="w-full h-48 object-cover">
                <div class="absolute top-3 right-3">
                    <span class="px-2 py-1 text-xs bg-neon-green/20 text-neon-green rounded-full">Beginner</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="flex space-x-2">
                        <button class="w-8 h-8 bg-neon-blue/80 hover:bg-neon-blue rounded-full flex items-center justify-center">
                            <i class="fas fa-play text-white text-xs"></i>
                        </button>
                        <button class="w-8 h-8 bg-neon-green/80 hover:bg-neon-green rounded-full flex items-center justify-center">
                            <i class="fas fa-edit text-white text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <h3 class="text-lg font-semibold text-white mb-2">Lunges</h3>
                <p class="text-sm text-gray-400 mb-3">Unilateral leg exercise for balance and strength</p>
                
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="px-2 py-1 text-xs bg-neon-green/20 text-neon-green rounded-full">Lower Body</span>
                    <span class="px-2 py-1 text-xs bg-neon-purple/20 text-neon-purple rounded-full">Bodyweight</span>
                </div>
                
                <div class="flex items-center justify-between text-sm text-gray-400">
                    <span><i class="fas fa-image mr-1"></i> 4 images</span>
                    <span><i class="fas fa-video mr-1"></i> 1 video</span>
                </div>
            </div>
        </div>

        <!-- Exercise Card 7 -->
        <div class="card rounded-xl overflow-hidden group hover:scale-105 transition-transform duration-300">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=250&fit=crop" alt="Burpee" class="w-full h-48 object-cover">
                <div class="absolute top-3 right-3">
                    <span class="px-2 py-1 text-xs bg-neon-orange/20 text-neon-orange rounded-full">Intermediate</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="flex space-x-2">
                        <button class="w-8 h-8 bg-neon-blue/80 hover:bg-neon-blue rounded-full flex items-center justify-center">
                            <i class="fas fa-play text-white text-xs"></i>
                        </button>
                        <button class="w-8 h-8 bg-neon-green/80 hover:bg-neon-green rounded-full flex items-center justify-center">
                            <i class="fas fa-edit text-white text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <h3 class="text-lg font-semibold text-white mb-2">Burpee</h3>
                <p class="text-sm text-gray-400 mb-3">High-intensity full body conditioning exercise</p>
                
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="px-2 py-1 text-xs bg-neon-blue/20 text-neon-blue rounded-full">Full Body</span>
                    <span class="px-2 py-1 text-xs bg-neon-purple/20 text-neon-purple rounded-full">Bodyweight</span>
                </div>
                
                <div class="flex items-center justify-between text-sm text-gray-400">
                    <span><i class="fas fa-image mr-1"></i> 3 images</span>
                    <span><i class="fas fa-video mr-1"></i> 2 videos</span>
                </div>
            </div>
        </div>

        <!-- Exercise Card 8 -->
        <div class="card rounded-xl overflow-hidden group hover:scale-105 transition-transform duration-300">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=250&fit=crop" alt="Mountain Climber" class="w-full h-48 object-cover">
                <div class="absolute top-3 right-3">
                    <span class="px-2 py-1 text-xs bg-neon-green/20 text-neon-green rounded-full">Beginner</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="flex space-x-2">
                        <button class="w-8 h-8 bg-neon-blue/80 hover:bg-neon-blue rounded-full flex items-center justify-center">
                            <i class="fas fa-play text-white text-xs"></i>
                        </button>
                        <button class="w-8 h-8 bg-neon-green/80 hover:bg-neon-green rounded-full flex items-center justify-center">
                            <i class="fas fa-edit text-white text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <h3 class="text-lg font-semibold text-white mb-2">Mountain Climber</h3>
                <p class="text-sm text-gray-400 mb-3">Dynamic core exercise with cardio benefits</p>
                
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="px-2 py-1 text-xs bg-neon-pink/20 text-neon-pink rounded-full">Core</span>
                    <span class="px-2 py-1 text-xs bg-neon-purple/20 text-neon-purple rounded-full">Bodyweight</span>
                </div>
                
                <div class="flex items-center justify-between text-sm text-gray-400">
                    <span><i class="fas fa-image mr-1"></i> 2 images</span>
                    <span><i class="fas fa-video mr-1"></i> 1 video</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between">
        <div class="text-sm text-gray-400">
            Showing 1 to 8 of 156 exercises
        </div>
        
        <div class="flex items-center space-x-2">
            <button class="px-3 py-2 text-sm bg-gray-700 hover:bg-gray-600 rounded-lg text-gray-300 transition-colors">
                Previous
            </button>
            
            <button class="px-3 py-2 text-sm bg-neon-blue text-white rounded-lg">1</button>
            <button class="px-3 py-2 text-sm bg-gray-700 hover:bg-gray-600 rounded-lg text-gray-300 transition-colors">2</button>
            <button class="px-3 py-2 text-sm bg-gray-700 hover:bg-gray-600 rounded-lg text-gray-300 transition-colors">3</button>
            
            <span class="px-3 py-2 text-sm text-gray-400">...</span>
            
            <button class="px-3 py-2 text-sm bg-gray-700 hover:bg-gray-600 rounded-lg text-gray-300 transition-colors">20</button>
            
            <button class="px-3 py-2 text-sm bg-gray-700 hover:bg-gray-600 rounded-lg text-gray-300 transition-colors">
                Next
            </button>
        </div>
    </div>
</div>
@endsection 
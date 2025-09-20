@extends('admin.layouts.app')

@section('title', 'Sessions')
@section('page-title', 'Sessions Management')
@section('page-description', 'Monitor and manage user workout sessions')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-white">Sessions</h1>
            <p class="text-gray-400">Monitor and manage user workout sessions</p>
        </div>
        
        <div class="flex space-x-3">
            <button class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg flex items-center space-x-2 transition-colors">
                <i class="fas fa-download text-gray-300"></i>
                <span class="text-gray-300">Export</span>
            </button>
            
            <a href="{{ route('admin.sessions.create') }}" class="px-4 py-2 bg-neon-green hover:bg-neon-green/80 rounded-lg flex items-center space-x-2 transition-colors">
                <i class="fas fa-plus text-white"></i>
                <span class="text-white">Create Session</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Active Sessions</p>
                    <p class="text-2xl font-bold text-white">24</p>
                </div>
                <div class="w-12 h-12 bg-neon-green/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-play text-neon-green text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Completed Today</p>
                    <p class="text-2xl font-bold text-white">156</p>
                </div>
                <div class="w-12 h-12 bg-neon-blue/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check text-neon-blue text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Avg. Duration</p>
                    <p class="text-2xl font-bold text-white">32m</p>
                </div>
                <div class="w-12 h-12 bg-neon-orange/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-neon-orange text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Success Rate</p>
                    <p class="text-2xl font-bold text-white">87%</p>
                </div>
                <div class="w-12 h-12 bg-neon-purple/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-neon-purple text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card rounded-xl p-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <div class="relative">
                    <input type="text" placeholder="Search sessions..." class="w-full pl-10 pr-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-neon-blue">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            
            <!-- Status Filter -->
            <div>
                <select class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-neon-blue">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="paused">Paused</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            
            <!-- Date Filter -->
            <div>
                <select class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-neon-blue">
                    <option value="">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                </select>
            </div>
            
            <!-- Goal Filter -->
            <div>
                <select class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-neon-blue">
                    <option value="">All Goals</option>
                    <option value="strength">Strength</option>
                    <option value="mobility">Mobility</option>
                    <option value="fat_loss">Fat Loss</option>
                    <option value="rehab">Rehab</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Sessions Timeline -->
    <div class="space-y-4">
        @forelse($sessions as $session)
        <!-- Session Item -->
        <div class="card rounded-xl p-6 border-l-4 {{ $session->status === 'active' ? 'border-neon-green' : ($session->status === 'completed' ? 'border-neon-blue' : 'border-gray-600') }}">
            <div class="flex items-start justify-between">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 {{ $session->status === 'active' ? 'bg-neon-green/20' : ($session->status === 'completed' ? 'bg-neon-blue/20' : 'bg-gray-600/20') }} rounded-lg flex items-center justify-center">
                        <i class="fas {{ $session->status === 'active' ? 'fa-play text-neon-green' : ($session->status === 'completed' ? 'fa-check text-neon-blue' : 'fa-pause text-gray-400') }}"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h3 class="text-lg font-semibold text-white">{{ $session->user->name ?? 'Unknown User' }}'s Workout</h3>
                            <span class="px-2 py-1 text-xs {{ $session->status === 'active' ? 'bg-neon-green/20 text-neon-green' : ($session->status === 'completed' ? 'bg-neon-blue/20 text-neon-blue' : 'bg-gray-600/20 text-gray-400') }} rounded-full">{{ ucfirst($session->status) }}</span>
                            <span class="px-2 py-1 text-xs bg-neon-blue/20 text-neon-blue rounded-full">{{ ucfirst($session->goal ?? 'General') }}</span>
                        </div>
                        
                        <p class="text-gray-400 mb-3">
                            Session {{ $session->status === 'completed' ? 'completed' : 'started' }} {{ $session->created_at->diffForHumans() }}
                            @if($session->sessionSteps && $session->sessionSteps->count() > 0)
                                • {{ $session->sessionSteps->count() }} exercises
                            @endif
                        </p>
                        
                        <div class="flex items-center space-x-6 text-sm text-gray-400">
                            @if($session->total_minutes)
                                <span><i class="fas fa-clock mr-1"></i> {{ $session->total_minutes }} min</span>
                            @endif
                            @if($session->sessionSteps && $session->sessionSteps->count() > 0)
                                <span><i class="fas fa-dumbbell mr-1"></i> {{ $session->sessionSteps->count() }} exercises</span>
                            @endif
                            @if($session->created_at)
                                <span><i class="fas fa-calendar mr-1"></i> {{ $session->created_at->format('M d, Y') }}</span>
                            @endif
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="mt-3">
                            <div class="flex justify-between text-xs text-gray-400 mb-1">
                                <span>Progress</span>
                                <span>37.5%</span>
                            </div>
                            <div class="w-full bg-gray-700 rounded-full h-2">
                                <div class="bg-neon-green h-2 rounded-full" style="width: 37.5%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button class="p-2 text-neon-blue hover:bg-neon-blue/20 rounded-lg transition-colors">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="p-2 text-neon-green hover:bg-neon-green/20 rounded-lg transition-colors">
                        <i class="fas fa-pause"></i>
                    </button>
                    <button class="p-2 text-red-400 hover:bg-red-400/20 rounded-lg transition-colors">
                        <i class="fas fa-stop"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Session Item 2 - Completed -->
        <div class="card rounded-xl p-6 border-l-4 border-neon-blue">
            <div class="flex items-start justify-between">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-neon-blue/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check text-neon-blue"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h3 class="text-lg font-semibold text-white">Sarah Wilson's Workout</h3>
                            <span class="px-2 py-1 text-xs bg-neon-blue/20 text-neon-blue rounded-full">Completed</span>
                            <span class="px-2 py-1 text-xs bg-neon-pink/20 text-neon-pink rounded-full">Fat Loss</span>
                        </div>
                        
                        <p class="text-gray-400 mb-3">Completed 2 hours ago • 8 exercises completed successfully</p>
                        
                        <div class="flex items-center space-x-6 text-sm text-gray-400">
                            <span><i class="fas fa-clock mr-1"></i> 28:15 duration</span>
                            <span><i class="fas fa-dumbbell mr-1"></i> 8/8 exercises</span>
                            <span><i class="fas fa-heart mr-1"></i> 132 BPM avg</span>
                            <span><i class="fas fa-fire mr-1"></i> 187 calories</span>
                        </div>
                        
                        <!-- Feedback Score -->
                        <div class="mt-3">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs text-gray-400">User Rating:</span>
                                <div class="flex space-x-1">
                                    <i class="fas fa-star text-neon-orange"></i>
                                    <i class="fas fa-star text-neon-orange"></i>
                                    <i class="fas fa-star text-neon-orange"></i>
                                    <i class="fas fa-star text-neon-orange"></i>
                                    <i class="fas fa-star text-gray-600"></i>
                                </div>
                                <span class="text-xs text-gray-400">(4.0/5)</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button class="p-2 text-neon-blue hover:bg-neon-blue/20 rounded-lg transition-colors">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="p-2 text-neon-green hover:bg-neon-green/20 rounded-lg transition-colors">
                        <i class="fas fa-chart-line"></i>
                    </button>
                    <button class="p-2 text-neon-purple hover:bg-neon-purple/20 rounded-lg transition-colors">
                        <i class="fas fa-share"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Session Item 3 - Paused -->
        <div class="card rounded-xl p-6 border-l-4 border-neon-orange">
            <div class="flex items-start justify-between">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-neon-orange/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-pause text-neon-orange"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h3 class="text-lg font-semibold text-white">Mike Johnson's Workout</h3>
                            <span class="px-2 py-1 text-xs bg-neon-orange/20 text-neon-orange rounded-full">Paused</span>
                            <span class="px-2 py-1 text-xs bg-neon-green/20 text-neon-green rounded-full">Mobility</span>
                        </div>
                        
                        <p class="text-gray-400 mb-3">Paused 45 minutes ago • User requested break</p>
                        
                        <div class="flex items-center space-x-6 text-sm text-gray-400">
                            <span><i class="fas fa-clock mr-1"></i> 12:08 elapsed</span>
                            <span><i class="fas fa-dumbbell mr-1"></i> 2/6 exercises</span>
                            <span><i class="fas fa-heart mr-1"></i> 98 BPM avg</span>
                            <span><i class="fas fa-fire mr-1"></i> 89 calories</span>
                        </div>
                        
                        <!-- Pause Reason -->
                        <div class="mt-3">
                            <span class="text-xs text-gray-400">Pause reason: User requested break</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button class="p-2 text-neon-blue hover:bg-neon-blue/20 rounded-lg transition-colors">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="p-2 text-neon-green hover:bg-neon-green/20 rounded-lg transition-colors">
                        <i class="fas fa-play"></i>
                    </button>
                    <button class="p-2 text-red-400 hover:bg-red-400/20 rounded-lg transition-colors">
                        <i class="fas fa-stop"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Session Item 4 - Completed -->
        <div class="card rounded-xl p-6 border-l-4 border-neon-blue">
            <div class="flex items-start justify-between">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-neon-blue/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check text-neon-blue"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h3 class="text-lg font-semibold text-white">Emma Davis's Workout</h3>
                            <span class="px-2 py-1 text-xs bg-neon-blue/20 text-neon-blue rounded-full">Completed</span>
                            <span class="px-2 py-1 text-xs bg-neon-orange/20 text-neon-orange rounded-full">Rehab</span>
                        </div>
                        
                        <p class="text-gray-400 mb-3">Completed 4 hours ago • 6 exercises completed with modifications</p>
                        
                        <div class="flex items-center space-x-6 text-sm text-gray-400">
                            <span><i class="fas fa-clock mr-1"></i> 22:45 duration</span>
                            <span><i class="fas fa-dumbbell mr-1"></i> 6/6 exercises</span>
                            <span><i class="fas fa-heart mr-1"></i> 118 BPM avg</span>
                            <span><i class="fas fa-fire mr-1"></i> 156 calories</span>
                        </div>
                        
                        <!-- Feedback Score -->
                        <div class="mt-3">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs text-gray-400">User Rating:</span>
                                <div class="flex space-x-1">
                                    <i class="fas fa-star text-neon-orange"></i>
                                    <i class="fas fa-star text-neon-orange"></i>
                                    <i class="fas fa-star text-neon-orange"></i>
                                    <i class="fas fa-star text-neon-orange"></i>
                                    <i class="fas fa-star text-neon-orange"></i>
                                </div>
                                <span class="text-xs text-gray-400">(5.0/5)</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button class="p-2 text-neon-blue hover:bg-neon-blue/20 rounded-lg transition-colors">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="p-2 text-neon-green hover:bg-neon-green/20 rounded-lg transition-colors">
                        <i class="fas fa-chart-line"></i>
                    </button>
                    <button class="p-2 text-neon-purple hover:bg-neon-purple/20 rounded-lg transition-colors">
                        <i class="fas fa-share"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Session Item 5 - Cancelled -->
        <div class="card rounded-xl p-6 border-l-4 border-red-500">
            <div class="flex items-start justify-between">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-red-500/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-times text-red-500"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h3 class="text-lg font-semibold text-white">Alex Chen's Workout</h3>
                            <span class="px-2 py-1 text-xs bg-red-500/20 text-red-500 rounded-full">Cancelled</span>
                            <span class="px-2 py-1 text-xs bg-neon-blue/20 text-neon-blue rounded-full">Strength</span>
                        </div>
                        
                        <p class="text-gray-400 mb-3">Cancelled 6 hours ago • User had to leave early</p>
                        
                        <div class="flex items-center space-x-6 text-sm text-gray-400">
                            <span><i class="fas fa-clock mr-1"></i> 8:32 elapsed</span>
                            <span><i class="fas fa-dumbbell mr-1"></i> 1/8 exercises</span>
                            <span><i class="fas fa-heart mr-1"></i> 125 BPM avg</span>
                            <span><i class="fas fa-fire mr-1"></i> 67 calories</span>
                        </div>
                        
                        <!-- Cancellation Reason -->
                        <div class="mt-3">
                            <span class="text-xs text-gray-400">Cancellation reason: User had to leave early</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button class="p-2 text-neon-blue hover:bg-neon-blue/20 rounded-lg transition-colors">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="p-2 text-neon-green hover:bg-neon-green/20 rounded-lg transition-colors">
                        <i class="fas fa-redo"></i>
                    </button>
                    <button class="p-2 text-neon-purple hover:bg-neon-purple/20 rounded-lg transition-colors">
                        <i class="fas fa-share"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

        @empty
        <div class="text-center py-12">
            <div class="w-16 h-16 bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-dumbbell text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-white mb-2">No Sessions Found</h3>
            <p class="text-gray-400 mb-6">No workout sessions have been recorded yet.</p>
            <a href="{{ route('admin.sessions.create') }}" class="inline-flex items-center px-4 py-2 bg-neon-blue text-white rounded-lg hover:bg-neon-blue/80 transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Create First Session
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between">
        <div class="text-sm text-gray-400">
            Showing {{ $sessions->firstItem() ?? 0 }} to {{ $sessions->lastItem() ?? 0 }} of {{ $sessions->total() }} sessions
        </div>
        
        {{ $sessions->links() }}
    </div>
</div>
@endsection 
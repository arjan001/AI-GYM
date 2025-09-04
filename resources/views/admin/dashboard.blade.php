@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview of your gym coaching system')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="stat-card rounded-xl p-6 animate-float">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-400">Total Users</p>
                    <p class="text-3xl font-bold text-white">1,247</p>
                    <p class="text-xs text-neon-green mt-1">
                        <i class="fas fa-arrow-up"></i> +12% from last month
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-neon-green to-neon-blue rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Active Sessions -->
        <div class="stat-card rounded-xl p-6 animate-float" style="animation-delay: 0.5s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-400">Active Sessions</p>
                    <p class="text-3xl font-bold text-white">89</p>
                    <p class="text-xs text-neon-blue mt-1">
                        <i class="fas fa-clock"></i> 23 sessions today
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-neon-blue to-neon-purple rounded-lg flex items-center justify-center">
                    <i class="fas fa-dumbbell text-white text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Exercises -->
        <div class="stat-card rounded-xl p-6 animate-float" style="animation-delay: 1s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-400">Total Exercises</p>
                    <p class="text-3xl font-bold text-white">156</p>
                    <p class="text-xs text-neon-orange mt-1">
                        <i class="fas fa-plus"></i> 8 new this week
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-neon-orange to-neon-pink rounded-lg flex items-center justify-center">
                    <i class="fas fa-running text-white text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Feedback Score -->
        <div class="stat-card rounded-xl p-6 animate-float" style="animation-delay: 1.5s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-400">Avg. Feedback</p>
                    <p class="text-3xl font-bold text-white">8.4</p>
                    <p class="text-xs text-neon-pink mt-1">
                        <i class="fas fa-star"></i> Excellent rating
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-neon-pink to-neon-purple rounded-lg flex items-center justify-center">
                    <i class="fas fa-star text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- User Activity Chart -->
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-white">User Activity</h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-xs bg-neon-blue/20 text-neon-blue rounded-lg">7D</button>
                    <button class="px-3 py-1 text-xs bg-gray-700 text-gray-300 rounded-lg">30D</button>
                    <button class="px-3 py-1 text-xs bg-gray-700 text-gray-300 rounded-lg">90D</button>
                </div>
            </div>
            <div class="h-64">
                <canvas id="userActivityChart"></canvas>
            </div>
        </div>

        <!-- Session Completion -->
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-white">Session Completion</h3>
                <div class="text-sm text-gray-400">This Week</div>
            </div>
            <div class="h-64">
                <canvas id="sessionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Users -->
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-white">Recent Users</h3>
                <a href="{{ route('admin.users.index') }}" class="text-neon-blue text-sm hover:underline">View All</a>
            </div>
            <div class="space-y-4">
                <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800/50 transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-r from-neon-green to-neon-blue rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-white">{{ $recentUsers->first()->name ?? 'No users yet' }}</p>
                        <p class="text-xs text-gray-400">Joined 2 hours ago</p>
                    </div>
                    <span class="px-2 py-1 text-xs bg-neon-green/20 text-neon-green rounded-full">New</span>
                </div>
                
                <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800/50 transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-r from-neon-purple to-neon-pink rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-white">Sarah Wilson</p>
                        <p class="text-xs text-gray-400">Completed session</p>
                    </div>
                    <span class="px-2 py-1 text-xs bg-neon-blue/20 text-neon-blue rounded-full">Active</span>
                </div>
                
                <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800/50 transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-r from-neon-orange to-neon-green rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-white">Mike Johnson</p>
                        <p class="text-xs text-gray-400">Updated profile</p>
                    </div>
                    <span class="px-2 py-1 text-xs bg-neon-orange/20 text-neon-orange rounded-full">Updated</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card rounded-xl p-6">
            <h3 class="text-lg font-semibold text-white mb-6">Quick Actions</h3>
            <div class="space-y-3">
                <a href="{{ route('admin.exercises.create') }}" class="btn-primary w-full px-4 py-3 rounded-lg flex items-center justify-center space-x-2 hover:scale-105 transition-transform">
                    <i class="fas fa-plus"></i>
                    <span>Add Exercise</span>
                </a>
                
                <a href="{{ route('admin.users.create') }}" class="w-full px-4 py-3 rounded-lg flex items-center justify-center space-x-2 bg-gray-700 hover:bg-gray-600 transition-colors">
                    <i class="fas fa-user-plus"></i>
                    <span>Add User</span>
                </a>
                
                <a href="{{ route('admin.media.upload') }}" class="w-full px-4 py-3 rounded-lg flex items-center justify-center space-x-2 bg-gray-700 hover:bg-gray-600 transition-colors">
                    <i class="fas fa-upload"></i>
                    <span>Upload Media</span>
                </a>
                
                <a href="{{ route('admin.reports.generate') }}" class="w-full px-4 py-3 rounded-lg flex items-center justify-center space-x-2 bg-gray-700 hover:bg-gray-600 transition-colors">
                    <i class="fas fa-file-export"></i>
                    <span>Generate Report</span>
                </a>
            </div>
        </div>

        <!-- System Status -->
        <div class="card rounded-xl p-6">
            <h3 class="text-lg font-semibold text-white mb-6">System Status</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-neon-green rounded-full animate-pulse"></div>
                        <span class="text-sm text-white">WhatsApp Bot</span>
                    </div>
                    <span class="text-xs text-neon-green">Online</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-neon-green rounded-full animate-pulse"></div>
                        <span class="text-sm text:white">Database</span>
                    </div>
                    <span class="text-xs text-neon-green">Connected</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-neon-orange rounded-full animate-pulse"></div>
                        <span class="text-sm text-white">Media Storage</span>
                    </div>
                    <span class="text-xs text-neon-orange">75% Used</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-neon-green rounded-full animate-pulse"></div>
                        <span class="text-sm text-white">Queue System</span>
                    </div>
                    <span class="text-xs text-neon-green">Active</span>
                </div>
            </div>
            
            <div class="mt-6 pt-4 border-t border-gray-700">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-400">Uptime</span>
                    <span class="text-white">99.9%</span>
                </div>
                <div class="flex items-center justify-between text-sm mt-2">
                    <span class="text-gray-400">Response Time</span>
                    <span class="text-white">45ms</span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// User Activity Chart
const userCtx = document.getElementById('userActivityChart').getContext('2d');
new Chart(userCtx, {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
            label: 'Active Users',
            data: [65, 78, 90, 85, 95, 88, 92],
            borderColor: '#00d4ff',
            backgroundColor: 'rgba(0, 212, 255, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(255, 255, 255, 0.1)'
                },
                ticks: {
                    color: '#9ca3af'
                }
            },
            x: {
                grid: {
                    color: 'rgba(255, 255, 255, 0.1)'
                },
                ticks: {
                    color: '#9ca3af'
                }
            }
        }
    }
});

// Session Completion Chart
const sessionCtx = document.getElementById('sessionChart').getContext('2d');
new Chart(sessionCtx, {
    type: 'doughnut',
    data: {
        labels: ['Completed', 'In Progress', 'Skipped'],
        datasets: [{
            data: [75, 15, 10],
            backgroundColor: [
                '#10b981',
                '#00d4ff',
                '#f59e0b'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#9ca3af',
                    padding: 20
                }
            }
        }
    }
});
</script>
@endpush
@endsection 
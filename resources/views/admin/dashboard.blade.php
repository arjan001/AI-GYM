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
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_users']) }}</p>
                    <p class="text-xs text-neon-green mt-1">
                        <i class="fas fa-arrow-up"></i> {{ $stats['active_users'] }} active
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
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_sessions']) }}</p>
                    <p class="text-xs text-neon-blue mt-1">
                        <i class="fas fa-check"></i> {{ $stats['completed_sessions'] }} completed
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
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_exercises']) }}</p>
                    <p class="text-xs text-neon-orange mt-1">
                        <i class="fas fa-database"></i> In database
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
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_feedback']) }}</p>
                    <p class="text-xs text-neon-pink mt-1">
                        <i class="fas fa-comments"></i> User responses
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-neon-pink to-neon-purple rounded-lg flex items-center justify-center">
                    <i class="fas fa-star text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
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

        <!-- WhatsApp QR Code -->
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-white">WhatsApp Connection</h3>
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 {{ $baileysStatus ? 'bg-neon-green' : 'bg-red-500' }} rounded-full animate-pulse"></div>
                    <span class="text-xs {{ $baileysStatus ? 'text-neon-green' : 'text-red-400' }}">
                        {{ $baileysStatus ? 'Connected' : 'Disconnected' }}
                    </span>
                </div>
            </div>
            
            @if($baileysStatus && $qrCode)
                <div class="text-center">
                    <div class="bg-white p-4 rounded-lg inline-block mb-4">
                        <img src="data:image/png;base64,{{ $qrCode }}" alt="WhatsApp QR Code" class="w-48 h-48 mx-auto">
                    </div>
                    <p class="text-sm text-gray-400 mb-4">
                        Scan this QR code with WhatsApp to connect your bot
                    </p>
                    <button onclick="refreshQRCode()" class="btn-primary px-4 py-2 rounded-lg text-sm">
                        <i class="fas fa-sync-alt mr-2"></i>
                        Refresh QR Code
                    </button>
                </div>
            @elseif($baileysStatus)
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-neon-green/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check text-neon-green text-2xl"></i>
                    </div>
                    <p class="text-white font-medium mb-2">WhatsApp Connected</p>
                    <p class="text-sm text-gray-400">Your bot is ready to receive messages</p>
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-red-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-red-400 text-2xl"></i>
                    </div>
                    <p class="text-white font-medium mb-2">Service Unavailable</p>
                    <p class="text-sm text-gray-400">Baileys service is not running</p>
                    <a href="{{ route('admin.settings.index') }}" class="btn-primary px-4 py-2 rounded-lg text-sm mt-4 inline-block">
                        <i class="fas fa-cog mr-2"></i>
                        Check Settings
                    </a>
                </div>
            @endif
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
                @forelse($recentUsers as $user)
                <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800/50 transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-r from-neon-green to-neon-blue rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-white">{{ $user->name }}</p>
                        <p class="text-xs text-gray-400">Joined {{ $user->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs {{ $user->is_active ? 'bg-neon-green/20 text-neon-green' : 'bg-gray-600/20 text-gray-400' }} rounded-full">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                @empty
                <div class="text-center py-8">
                    <i class="fas fa-users text-gray-500 text-3xl mb-2"></i>
                    <p class="text-gray-400">No users yet</p>
                </div>
                @endforelse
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
            labels: {!! json_encode(array_keys($userGrowth)) !!},
            datasets: [{
                label: 'User Growth',
                data: {!! json_encode(array_values($userGrowth)) !!},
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
            labels: {!! json_encode(array_keys($sessionActivity)) !!},
            datasets: [{
                data: {!! json_encode(array_values($sessionActivity)) !!},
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

// Refresh QR Code function
function refreshQRCode() {
    // Reload the page to get fresh QR code
    window.location.reload();
}

// Auto-refresh QR code every 30 seconds if QR code is displayed
@if($baileysStatus && $qrCode)
setInterval(function() {
    // Check if we still need QR code (not connected)
    fetch('/admin/dashboard')
        .then(response => response.text())
        .then(html => {
            // Simple check - if the page still shows QR code, reload
            if (html.includes('data:image/png;base64,')) {
                window.location.reload();
            }
        })
        .catch(error => console.log('QR refresh check failed:', error));
}, 30000);
@endif
</script>
@endpush
@endsection 
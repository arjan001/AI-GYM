@extends('admin.layouts.app')

@section('title', 'Analytics')
@section('page-title', 'Analytics Dashboard')
@section('page-description', 'Comprehensive insights and performance metrics')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-white">Analytics</h1>
            <p class="text-gray-400">Comprehensive insights and performance metrics</p>
        </div>
        
        <div class="flex space-x-3">
            <select class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-gray-300 focus:outline-none">
                <option value="7d">Last 7 days</option>
                <option value="30d">Last 30 days</option>
                <option value="90d">Last 90 days</option>
                <option value="1y">Last year</option>
            </select>
            
            <button class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg flex items-center space-x-2 transition-colors">
                <i class="fas fa-download text-gray-300"></i>
                <span class="text-gray-300">Export Report</span>
            </button>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-gray-400">Total Users</p>
                    <p class="text-3xl font-bold text-white">2,847</p>
                </div>
                <div class="w-12 h-12 bg-neon-blue/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-neon-blue text-xl"></i>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <i class="fas fa-arrow-up text-neon-green text-sm"></i>
                <span class="text-sm text-neon-green">+12.5%</span>
                <span class="text-sm text-gray-400">from last month</span>
            </div>
        </div>
        
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-gray-400">Active Sessions</p>
                    <p class="text-3xl font-bold text-white">156</p>
                </div>
                <div class="w-12 h-12 bg-neon-green/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-play text-neon-green text-xl"></i>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <i class="fas fa-arrow-up text-neon-green text-sm"></i>
                <span class="text-sm text-neon-green">+8.3%</span>
                <span class="text-sm text-gray-400">from last week</span>
            </div>
        </div>
        
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-gray-400">Completion Rate</p>
                    <p class="text-3xl font-bold text-white">87.2%</p>
                </div>
                <div class="w-12 h-12 bg-neon-purple/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-neon-purple text-xl"></i>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <i class="fas fa-arrow-up text-neon-green text-sm"></i>
                <span class="text-sm text-neon-green">+2.1%</span>
                <span class="text-sm text-gray-400">from last month</span>
            </div>
        </div>
        
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-gray-400">Avg. Session Time</p>
                    <p class="text-3xl font-bold text-white">32m</p>
                </div>
                <div class="w-12 h-12 bg-neon-orange/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-neon-orange text-xl"></i>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <i class="fas fa-arrow-down text-red-400 text-sm"></i>
                <span class="text-sm text-red-400">-1.2%</span>
                <span class="text-sm text-gray-400">from last month</span>
            </div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- User Growth Chart -->
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-white">User Growth</h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-xs bg-neon-blue text-white rounded-lg">New Users</button>
                    <button class="px-3 py-1 text-xs bg-gray-700 text-gray-300 rounded-lg">Active Users</button>
                </div>
            </div>
            <div class="h-64">
                <canvas id="userGrowthChart"></canvas>
            </div>
        </div>
        
        <!-- Session Activity Chart -->
        <div class="card rounded-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-white">Session Activity</h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-xs bg-neon-green text-white rounded-lg">Daily</button>
                    <button class="px-3 py-1 text-xs bg-gray-700 text-gray-300 rounded-lg">Weekly</button>
                </div>
            </div>
            <div class="h-64">
                <canvas id="sessionActivityChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Goal Distribution -->
        <div class="card rounded-xl p-6">
            <h3 class="text-lg font-semibold text-white mb-6">Goal Distribution</h3>
            <div class="h-64">
                <canvas id="goalDistributionChart"></canvas>
            </div>
        </div>
        
        <!-- Exercise Popularity -->
        <div class="card rounded-xl p-6">
            <h3 class="text-lg font-semibold text-white mb-6">Most Popular Exercises</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-neon-blue/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-dumbbell text-neon-blue text-sm"></i>
                        </div>
                        <span class="text-white">Push-ups</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-20 bg-gray-700 rounded-full h-2">
                            <div class="bg-neon-blue h-2 rounded-full" style="width: 85%"></div>
                        </div>
                        <span class="text-sm text-gray-400">85%</span>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-neon-green/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-dumbbell text-neon-green text-sm"></i>
                        </div>
                        <span class="text-white">Squats</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-20 bg-gray-700 rounded-full h-2">
                            <div class="bg-neon-green h-2 rounded-full" style="width: 72%"></div>
                        </div>
                        <span class="text-sm text-gray-400">72%</span>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-neon-purple/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-dumbbell text-neon-purple text-sm"></i>
                        </div>
                        <span class="text-white">Planks</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-20 bg-gray-700 rounded-full h-2">
                            <div class="bg-neon-purple h-2 rounded-full" style="width: 68%"></div>
                        </div>
                        <span class="text-sm text-gray-400">68%</span>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-neon-orange/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-dumbbell text-neon-orange text-sm"></i>
                        </div>
                        <span class="text-white">Lunges</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-20 bg-gray-700 rounded-full h-2">
                            <div class="bg-neon-orange h-2 rounded-full" style="width: 61%"></div>
                        </div>
                        <span class="text-sm text-gray-400">61%</span>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-neon-pink/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-dumbbell text-neon-pink text-sm"></i>
                        </div>
                        <span class="text-white">Burpees</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-20 bg-gray-700 rounded-full h-2">
                            <div class="bg-neon-pink h-2 rounded-full" style="width: 54%"></div>
                        </div>
                        <span class="text-sm text-gray-400">54%</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- User Engagement -->
        <div class="card rounded-xl p-6">
            <h3 class="text-lg font-semibold text-white mb-6">User Engagement</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-400">Daily Active Users</span>
                    <span class="text-white font-semibold">1,247</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-400">Weekly Active Users</span>
                    <span class="text-white font-semibold">2,156</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-400">Monthly Active Users</span>
                    <span class="text-white font-semibold">2,847</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-400">Avg. Sessions per User</span>
                    <span class="text-white font-semibold">3.2</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-400">Retention Rate (30d)</span>
                    <span class="text-white font-semibold">78.5%</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-400">Churn Rate</span>
                    <span class="text-white font-semibold">2.1%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Session Performance -->
        <div class="card rounded-xl p-6">
            <h3 class="text-lg font-semibold text-white mb-6">Session Performance</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-800/50 rounded-lg">
                    <div>
                        <p class="text-white font-medium">Average Session Duration</p>
                        <p class="text-sm text-gray-400">Time spent per workout</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-white">32m 15s</p>
                        <p class="text-sm text-neon-green">+2.3% vs last month</p>
                    </div>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-gray-800/50 rounded-lg">
                    <div>
                        <p class="text-white font-medium">Exercise Completion Rate</p>
                        <p class="text-sm text-gray-400">Exercises completed vs planned</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-white">94.2%</p>
                        <p class="text-sm text-neon-green">+1.8% vs last month</p>
                    </div>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-gray-800/50 rounded-lg">
                    <div>
                        <p class="text-white font-medium">User Satisfaction</p>
                        <p class="text-sm text-gray-400">Average rating per session</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-white">4.6/5</p>
                        <p class="text-sm text-neon-green">+0.2 vs last month</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Geographic Distribution -->
        <div class="card rounded-xl p-6">
            <h3 class="text-lg font-semibold text-white mb-6">Geographic Distribution</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-neon-blue rounded-full"></div>
                        <span class="text-white">United States</span>
                    </div>
                    <span class="text-gray-400">45.2%</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-neon-green rounded-full"></div>
                        <span class="text-white">United Kingdom</span>
                    </div>
                    <span class="text-gray-400">18.7%</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-neon-purple rounded-full"></div>
                        <span class="text-white">Canada</span>
                    </div>
                    <span class="text-gray-400">12.3%</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-neon-orange rounded-full"></div>
                        <span class="text-white">Australia</span>
                    </div>
                    <span class="text-gray-400">8.9%</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-neon-pink rounded-full"></div>
                        <span class="text-white">Germany</span>
                    </div>
                    <span class="text-gray-400">6.1%</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-gray-600 rounded-full"></div>
                        <span class="text-white">Other</span>
                    </div>
                    <span class="text-gray-400">8.8%</span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// User Growth Chart
const userGrowthCtx = document.getElementById('userGrowthChart').getContext('2d');
new Chart(userGrowthCtx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
        datasets: [{
            label: 'New Users',
            data: [120, 190, 300, 500, 200, 300, 450],
            borderColor: '#00d4ff',
            backgroundColor: 'rgba(0, 212, 255, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Active Users',
            data: [80, 150, 250, 400, 180, 280, 380],
            borderColor: '#00ff88',
            backgroundColor: 'rgba(0, 255, 136, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: '#9ca3af'
                }
            }
        },
        scales: {
            x: {
                ticks: { color: '#9ca3af' },
                grid: { color: '#374151' }
            },
            y: {
                ticks: { color: '#9ca3af' },
                grid: { color: '#374151' }
            }
        }
    }
});

// Session Activity Chart
const sessionActivityCtx = document.getElementById('sessionActivityChart').getContext('2d');
new Chart(sessionActivityCtx, {
    type: 'bar',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
            label: 'Sessions',
            data: [65, 59, 80, 81, 56, 55, 40],
            backgroundColor: [
                'rgba(0, 212, 255, 0.8)',
                'rgba(0, 255, 136, 0.8)',
                'rgba(255, 64, 129, 0.8)',
                'rgba(255, 152, 0, 0.8)',
                'rgba(156, 39, 176, 0.8)',
                'rgba(255, 193, 7, 0.8)',
                'rgba(76, 175, 80, 0.8)'
            ]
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
            x: {
                ticks: { color: '#9ca3af' },
                grid: { color: '#374151' }
            },
            y: {
                ticks: { color: '#9ca3af' },
                grid: { color: '#374151' }
            }
        }
    }
});

// Goal Distribution Chart
const goalDistributionCtx = document.getElementById('goalDistributionChart').getContext('2d');
new Chart(goalDistributionCtx, {
    type: 'doughnut',
    data: {
        labels: ['Strength', 'Fat Loss', 'Mobility', 'Rehab'],
        datasets: [{
            data: [35, 28, 22, 15],
            backgroundColor: [
                '#00d4ff',
                '#ff4081',
                '#00ff88',
                '#ff9800'
            ]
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
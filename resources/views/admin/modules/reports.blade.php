@extends('admin.layouts.app')

@section('title', 'Reports - Gym Coach Admin')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Reports & Analytics</h1>
        <p class="text-gray-300">Generate comprehensive reports and insights about your gym coaching system</p>
    </div>

    <!-- Report Types -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl p-6 cursor-pointer hover:from-blue-700 hover:to-blue-800 transition-all">
            <div class="flex items-center">
                <div class="p-3 bg-blue-500 rounded-lg">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-blue-100 text-sm">User Reports</p>
                    <p class="text-white text-lg font-semibold">Growth & Activity</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-xl p-6 cursor-pointer hover:from-green-700 hover:to-green-800 transition-all">
            <div class="flex items-center">
                <div class="p-3 bg-green-500 rounded-lg">
                    <i class="fas fa-dumbbell text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-green-100 text-sm">Exercise Reports</p>
                    <p class="text-white text-lg font-semibold">Performance & Usage</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-xl p-6 cursor-pointer hover:from-purple-700 hover:to-purple-800 transition-all">
            <div class="flex items-center">
                <div class="p-3 bg-purple-500 rounded-lg">
                    <i class="fas fa-chart-line text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-purple-100 text-sm">Session Reports</p>
                    <p class="text-white text-lg font-semibold">Completion & Progress</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-xl p-6 cursor-pointer hover:from-orange-700 hover:to-orange-800 transition-all">
            <div class="flex items-center">
                <div class="p-3 bg-orange-500 rounded-lg">
                    <i class="fas fa-star text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-orange-100 text-sm">Feedback Reports</p>
                    <p class="text-white text-lg font-semibold">Satisfaction & Issues</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl p-6 cursor-pointer hover:from-red-700 hover:to-red-800 transition-all">
            <div class="flex items-center">
                <div class="p-3 bg-red-500 rounded-lg">
                    <i class="fas fa-cog text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-red-100 text-sm">System Reports</p>
                    <p class="text-white text-lg font-semibold">Performance & Health</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-xl p-6 cursor-pointer hover:from-indigo-700 hover:to-indigo-800 transition-all">
            <div class="flex items-center">
                <div class="p-3 bg-indigo-500 rounded-lg">
                    <i class="fas fa-file-alt text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-indigo-100 text-sm">Custom Reports</p>
                    <p class="text-white text-lg font-semibold">Build Your Own</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Generator -->
    <div class="bg-gray-800 rounded-xl p-6 mb-6">
        <h2 class="text-2xl font-bold text-white mb-6">Generate Report</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Report Type Selection -->
            <div class="bg-gray-700 rounded-lg p-6">
                <h3 class="text-white text-lg font-semibold mb-4">Report Type</h3>
                <div class="space-y-3">
                    <label class="flex items-center">
                        <input type="radio" name="reportType" value="user" class="mr-3" checked>
                        <span class="text-gray-300">User Activity Report</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="reportType" value="exercise" class="mr-3">
                        <span class="text-gray-300">Exercise Performance Report</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="reportType" value="session" class="mr-3">
                        <span class="text-gray-300">Session Completion Report</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="reportType" value="feedback" class="mr-3">
                        <span class="text-gray-300">Feedback Analysis Report</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="reportType" value="system" class="mr-3">
                        <span class="text-gray-300">System Health Report</span>
                    </label>
                </div>
            </div>

            <!-- Date Range -->
            <div class="bg-gray-700 rounded-lg p-6">
                <h3 class="text-white text-lg font-semibold mb-4">Date Range</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">From Date</label>
                        <input type="date" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">To Date</label>
                        <input type="date" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                    </div>
                    <div class="flex space-x-2">
                        <button class="flex-1 bg-gray-600 hover:bg-gray-500 text-white px-3 py-2 rounded-lg text-sm">Last 7 days</button>
                        <button class="flex-1 bg-gray-600 hover:bg-gray-500 text-white px-3 py-2 rounded-lg text-sm">Last 30 days</button>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-gray-700 rounded-lg p-6">
                <h3 class="text-white text-lg font-semibold mb-4">Filters</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">User Status</label>
                        <select class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                            <option>All Users</option>
                            <option>Active Users</option>
                            <option>Inactive Users</option>
                            <option>New Users</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Exercise Category</label>
                        <select class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                            <option>All Categories</option>
                            <option>Upper Body</option>
                            <option>Lower Body</option>
                            <option>Core</option>
                            <option>Full Body</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Goal Type</label>
                        <select class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                            <option>All Goals</option>
                            <option>Strength</option>
                            <option>Mobility</option>
                            <option>Fat Loss</option>
                            <option>Rehab</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Generate Button -->
        <div class="mt-6 flex justify-center">
            <button class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-8 rounded-lg text-lg">
                <i class="fas fa-chart-bar mr-2"></i>Generate Report
            </button>
        </div>
    </div>

    <!-- Sample Reports -->
    <div class="space-y-6">
        <!-- User Activity Report -->
        <div class="bg-gray-800 rounded-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white">User Activity Report</h2>
                <div class="flex space-x-2">
                    <button class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-download mr-2"></i>Export PDF
                    </button>
                    <button class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-file-excel mr-2"></i>Export Excel
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- User Growth Chart -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">User Growth</h3>
                    <canvas id="userGrowthChart" width="400" height="200"></canvas>
                </div>

                <!-- User Engagement Chart -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">User Engagement</h3>
                    <canvas id="userEngagementChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- User Statistics Table -->
            <div class="bg-gray-700 rounded-lg p-6">
                <h3 class="text-white text-lg font-semibold mb-4">User Statistics</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-600 text-gray-300">
                            <tr>
                                <th class="px-4 py-3 font-medium">Metric</th>
                                <th class="px-4 py-3 font-medium">This Month</th>
                                <th class="px-4 py-3 font-medium">Last Month</th>
                                <th class="px-4 py-3 font-medium">Change</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-300">
                            <tr class="border-b border-gray-600">
                                <td class="px-4 py-3">Total Users</td>
                                <td class="px-4 py-3">1,247</td>
                                <td class="px-4 py-3">1,156</td>
                                <td class="px-4 py-3 text-green-400">+7.9%</td>
                            </tr>
                            <tr class="border-b border-gray-600">
                                <td class="px-4 py-3">Active Users</td>
                                <td class="px-4 py-3">892</td>
                                <td class="px-4 py-3">834</td>
                                <td class="px-4 py-3 text-green-400">+7.0%</td>
                            </tr>
                            <tr class="border-b border-gray-600">
                                <td class="px-4 py-3">New Registrations</td>
                                <td class="px-4 py-3">156</td>
                                <td class="px-4 py-3">143</td>
                                <td class="px-4 py-3 text-green-400">+9.1%</td>
                            </tr>
                            <tr class="border-b border-gray-600">
                                <td class="px-4 py-3">Session Completion Rate</td>
                                <td class="px-4 py-3">87.3%</td>
                                <td class="px-4 py-3">85.1%</td>
                                <td class="px-4 py-3 text-green-400">+2.2%</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">Average Session Duration</td>
                                <td class="px-4 py-3">42.5 min</td>
                                <td class="px-4 py-3">41.2 min</td>
                                <td class="px-4 py-3 text-green-400">+3.2%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Exercise Performance Report -->
        <div class="bg-gray-800 rounded-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white">Exercise Performance Report</h2>
                <div class="flex space-x-2">
                    <button class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-download mr-2"></i>Export PDF
                    </button>
                    <button class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-file-excel mr-2"></i>Export Excel
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Exercise Popularity Chart -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Most Popular Exercises</h3>
                    <canvas id="exercisePopularityChart" width="400" height="200"></canvas>
                </div>

                <!-- Difficulty Distribution Chart -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Difficulty Distribution</h3>
                    <canvas id="difficultyDistributionChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- Exercise Performance Table -->
            <div class="bg-gray-700 rounded-lg p-6">
                <h3 class="text-white text-lg font-semibold mb-4">Exercise Performance Details</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-600 text-gray-300">
                            <tr>
                                <th class="px-4 py-3 font-medium">Exercise</th>
                                <th class="px-4 py-3 font-medium">Category</th>
                                <th class="px-4 py-3 font-medium">Usage Count</th>
                                <th class="px-4 py-3 font-medium">Avg Difficulty</th>
                                <th class="px-4 py-3 font-medium">Completion Rate</th>
                                <th class="px-4 py-3 font-medium">User Rating</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-300">
                            <tr class="border-b border-gray-600">
                                <td class="px-4 py-3">Push Up</td>
                                <td class="px-4 py-3">Upper Body</td>
                                <td class="px-4 py-3">1,247</td>
                                <td class="px-4 py-3">6.8/10</td>
                                <td class="px-4 py-3 text-green-400">92%</td>
                                <td class="px-4 py-3">4.5/5</td>
                            </tr>
                            <tr class="border-b border-gray-600">
                                <td class="px-4 py-3">Squat</td>
                                <td class="px-4 py-3">Lower Body</td>
                                <td class="px-4 py-3">1,156</td>
                                <td class="px-4 py-3">5.2/10</td>
                                <td class="px-4 py-3 text-green-400">95%</td>
                                <td class="px-4 py-3">4.7/5</td>
                            </tr>
                            <tr class="border-b border-gray-600">
                                <td class="px-4 py-3">Plank</td>
                                <td class="px-4 py-3">Core</td>
                                <td class="px-4 py-3">987</td>
                                <td class="px-4 py-3">6.1/10</td>
                                <td class="px-4 py-3 text-green-400">88%</td>
                                <td class="px-4 py-3">4.3/5</td>
                            </tr>
                            <tr class="border-b border-gray-600">
                                <td class="px-4 py-3">Burpee</td>
                                <td class="px-4 py-3">Full Body</td>
                                <td class="px-4 py-3">756</td>
                                <td class="px-4 py-3">8.5/10</td>
                                <td class="px-4 py-3 text-yellow-400">67%</td>
                                <td class="px-4 py-3">3.8/5</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">Pull Up</td>
                                <td class="px-4 py-3">Upper Body</td>
                                <td class="px-4 py-3">634</td>
                                <td class="px-4 py-3">8.9/10</td>
                                <td class="px-4 py-3 text-red-400">45%</td>
                                <td class="px-4 py-3">3.5/5</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // User Growth Chart
    const userGrowthCtx = document.getElementById('userGrowthChart').getContext('2d');
    new Chart(userGrowthCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Total Users',
                data: [800, 920, 1050, 1150, 1200, 1247],
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#D1D5DB'
                    },
                    grid: {
                        color: '#374151'
                    }
                },
                x: {
                    ticks: {
                        color: '#D1D5DB'
                    },
                    grid: {
                        color: '#374151'
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#D1D5DB'
                    }
                }
            }
        }
    });

    // User Engagement Chart
    const userEngagementCtx = document.getElementById('userEngagementChart').getContext('2d');
    new Chart(userEngagementCtx, {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Inactive', 'New'],
            datasets: [{
                data: [892, 355, 156],
                backgroundColor: ['#10B981', '#6B7280', '#3B82F6']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: '#D1D5DB'
                    }
                }
            }
        }
    });

    // Exercise Popularity Chart
    const exercisePopularityCtx = document.getElementById('exercisePopularityChart').getContext('2d');
    new Chart(exercisePopularityCtx, {
        type: 'bar',
        data: {
            labels: ['Push Up', 'Squat', 'Plank', 'Burpee', 'Pull Up'],
            datasets: [{
                label: 'Usage Count',
                data: [1247, 1156, 987, 756, 634],
                backgroundColor: '#8B5CF6'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#D1D5DB'
                    },
                    grid: {
                        color: '#374151'
                    }
                },
                x: {
                    ticks: {
                        color: '#D1D5DB'
                    },
                    grid: {
                        color: '#374151'
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#D1D5DB'
                    }
                }
            }
        }
    });

    // Difficulty Distribution Chart
    const difficultyDistributionCtx = document.getElementById('difficultyDistributionChart').getContext('2d');
    new Chart(difficultyDistributionCtx, {
        type: 'pie',
        data: {
            labels: ['Easy (1-3)', 'Medium (4-6)', 'Hard (7-10)'],
            datasets: [{
                data: [25, 45, 30],
                backgroundColor: ['#10B981', '#F59E0B', '#EF4444']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: '#D1D5DB'
                    }
                }
            }
        }
    });
});
</script>
@endsection 
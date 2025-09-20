@extends('admin.layouts.app')

@section('title', 'Feedback Management - Gym Coach Admin')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Feedback Management</h1>
        <p class="text-gray-300">Monitor user feedback, difficulty scores, and exercise performance</p>
    </div>

    <!-- Feedback Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-500 rounded-lg">
                    <i class="fas fa-star text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-blue-100 text-sm">Avg Difficulty</p>
                    <p class="text-white text-2xl font-bold">6.2/10</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-500 rounded-lg">
                    <i class="fas fa-check-circle text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-green-100 text-sm">Completed</p>
                    <p class="text-white text-2xl font-bold">1,247</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-yellow-600 to-yellow-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-500 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-yellow-100 text-sm">Too Hard</p>
                    <p class="text-white text-2xl font-bold">89</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-red-500 rounded-lg">
                    <i class="fas fa-times-circle text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-red-100 text-sm">Skipped</p>
                    <p class="text-white text-2xl font-bold">156</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback Tabs -->
    <div class="bg-gray-800 rounded-xl p-6 mb-6">
        <div class="flex space-x-1 mb-6">
            <button class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium" onclick="showFeedbackTab('recent')">Recent Feedback</button>
            <button class="px-4 py-2 rounded-lg bg-gray-700 text-gray-300 font-medium hover:bg-gray-600" onclick="showFeedbackTab('analytics')">Analytics</button>
            <button class="px-4 py-2 rounded-lg bg-gray-700 text-gray-300 font-medium hover:bg-gray-600" onclick="showFeedbackTab('issues')">Issues</button>
        </div>

        <!-- Recent Feedback Tab -->
        <div id="recent-feedback-tab" class="feedback-tab-content">
            <!-- Search and Filters -->
            <div class="flex flex-col md:flex-row gap-4 mb-6">
                <div class="flex-1">
                    <input type="text" placeholder="Search by user or exercise..." class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white placeholder-gray-400">
                </div>
                <select class="bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white">
                    <option>All Difficulty Levels</option>
                    <option>1-3 (Easy)</option>
                    <option>4-6 (Medium)</option>
                    <option>7-10 (Hard)</option>
                </select>
                <select class="bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white">
                    <option>All Exercises</option>
                    <option>Push Ups</option>
                    <option>Squats</option>
                    <option>Planks</option>
                    <option>Burpees</option>
                </select>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>

            <!-- Feedback Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-700 text-gray-300">
                        <tr>
                            <th class="px-4 py-3 font-medium">User</th>
                            <th class="px-4 py-3 font-medium">Exercise</th>
                            <th class="px-4 py-3 font-medium">Difficulty</th>
                            <th class="px-4 py-3 font-medium">Reps Done</th>
                            <th class="px-4 py-3 font-medium">Notes</th>
                            <th class="px-4 py-3 font-medium">Date</th>
                            <th class="px-4 py-3 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-300">
                        <tr class="border-b border-gray-700 hover:bg-gray-700">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-medium mr-3">JD</div>
                                    <div>
                                        <p class="text-white font-medium">{{ $feedback->user->name ?? 'Unknown User' }}</p>
                                        <p class="text-gray-400 text-sm">{{ $feedback->user->phone ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div>
                                    <p class="text-white font-medium">Push Up</p>
                                    <p class="text-gray-400 text-sm">Upper Body</p>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <span class="bg-yellow-600 text-white text-xs px-2 py-1 rounded mr-2">7/10</span>
                                    <div class="flex space-x-1">
                                        <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-white font-medium">12/15</span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-gray-300 text-sm">Felt challenging but manageable. Good form maintained.</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-gray-400 text-sm">2 hours ago</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex space-x-2">
                                    <button class="text-blue-400 hover:text-blue-300"><i class="fas fa-eye"></i></button>
                                    <button class="text-green-400 hover:text-green-300"><i class="fas fa-check"></i></button>
                                    <button class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>

                        <tr class="border-b border-gray-700 hover:bg-gray-700">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center text-white text-sm font-medium mr-3">JS</div>
                                    <div>
                                        <p class="text-white font-medium">{{ $feedback->user->name ?? 'Unknown User' }}</p>
                                        <p class="text-gray-400 text-sm">{{ $feedback->user->phone ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div>
                                    <p class="text-white font-medium">Squat</p>
                                    <p class="text-gray-400 text-sm">Lower Body</p>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <span class="bg-green-600 text-white text-xs px-2 py-1 rounded mr-2">4/10</span>
                                    <div class="flex space-x-1">
                                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-white font-medium">20/20</span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-gray-300 text-sm">Easy to complete. Ready for more challenging variations.</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-gray-400 text-sm">4 hours ago</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex space-x-2">
                                    <button class="text-blue-400 hover:text-blue-300"><i class="fas fa-eye"></i></button>
                                    <button class="text-green-400 hover:text-green-300"><i class="fas fa-check"></i></button>
                                    <button class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>

                        <tr class="border-b border-gray-700 hover:bg-gray-700">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center text-white text-sm font-medium mr-3">MJ</div>
                                    <div>
                                        <p class="text-white font-medium">{{ $feedback->user->name ?? 'Unknown User' }}</p>
                                        <p class="text-gray-400 text-sm">{{ $feedback->user->phone ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div>
                                    <p class="text-white font-medium">Burpee</p>
                                    <p class="text-gray-400 text-sm">Full Body</p>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <span class="bg-red-600 text-white text-xs px-2 py-1 rounded mr-2">9/10</span>
                                    <div class="flex space-x-1">
                                        <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-white font-medium">5/10</span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-gray-300 text-sm">Too difficult. Need modification or alternative exercise.</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-gray-400 text-sm">6 hours ago</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex space-x-2">
                                    <button class="text-blue-400 hover:text-blue-300"><i class="fas fa-eye"></i></button>
                                    <button class="text-green-400 hover:text-green-300"><i class="fas fa-check"></i></button>
                                    <button class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>

                        <tr class="border-b border-gray-700 hover:bg-gray-700">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white text-sm font-medium mr-3">SL</div>
                                    <div>
                                        <p class="text-white font-medium">Sarah Lee</p>
                                        <p class="text-gray-400 text-sm">+1555666777</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div>
                                    <p class="text-white font-medium">Plank</p>
                                    <p class="text-gray-400 text-sm">Core</p>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <span class="bg-blue-600 text-white text-xs px-2 py-1 rounded mr-2">6/10</span>
                                    <div class="flex space-x-1">
                                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                        <div class="w-2 h-2 bg-gray-600 rounded-full"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-white font-medium">45s/60s</span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-gray-300 text-sm">Good form, but couldn't hold full duration. Will improve.</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-gray-400 text-sm">1 day ago</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex space-x-2">
                                    <button class="text-blue-400 hover:text-blue-300"><i class="fas fa-eye"></i></button>
                                    <button class="text-green-400 hover:text-green-300"><i class="fas fa-check"></i></button>
                                    <button class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Analytics Tab -->
        <div id="analytics-tab" class="feedback-tab-content hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Difficulty Distribution Chart -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Difficulty Distribution</h3>
                    <canvas id="difficultyChart" width="400" height="200"></canvas>
                </div>

                <!-- Exercise Performance Chart -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Exercise Performance</h3>
                    <canvas id="performanceChart" width="400" height="200"></canvas>
                </div>

                <!-- User Progress Chart -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">User Progress Over Time</h3>
                    <canvas id="progressChart" width="400" height="200"></canvas>
                </div>

                <!-- Feedback Trends -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Feedback Trends</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-300">Average difficulty this week</span>
                            <span class="text-white font-medium">6.2/10</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-300">Completion rate</span>
                            <span class="text-green-400 font-medium">87%</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-300">Most challenging exercise</span>
                            <span class="text-white font-medium">Burpee</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-300">Easiest exercise</span>
                            <span class="text-white font-medium">Squat</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Issues Tab -->
        <div id="issues-tab" class="feedback-tab-content hidden">
            <div class="space-y-6">
                <!-- High Difficulty Issues -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">High Difficulty Issues</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">Burpee - Multiple users reporting difficulty</p>
                                <p class="text-gray-300 text-sm">5 users rated 9-10/10 in the last 24 hours</p>
                            </div>
                            <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
                                Review
                            </button>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">Pull Up - Beginners struggling</p>
                                <p class="text-gray-300 text-sm">3 users unable to complete any reps</p>
                            </div>
                            <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
                                Review
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Form Issues -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Form Issues</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">Squat form concerns</p>
                                <p class="text-gray-300 text-sm">Users reporting knee pain during squats</p>
                            </div>
                            <button class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg text-sm">
                                Investigate
                            </button>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">Push up wrist issues</p>
                                <p class="text-gray-300 text-sm">Several users experiencing wrist discomfort</p>
                            </div>
                            <button class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg text-sm">
                                Investigate
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Equipment Issues -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Equipment Issues</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">Dumbbell exercises</p>
                                <p class="text-gray-300 text-sm">Users don't have access to dumbbells</p>
                            </div>
                            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                                Provide Alternatives
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function showFeedbackTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.feedback-tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('[onclick^="showFeedbackTab"]').forEach(btn => {
        btn.classList.remove('bg-blue-600', 'text-white');
        btn.classList.add('bg-gray-700', 'text-gray-300');
    });
    
    // Show selected tab
    document.getElementById(tabName + '-tab').classList.remove('hidden');
    
    // Add active class to clicked button
    event.target.classList.remove('bg-gray-700', 'text-gray-300');
    event.target.classList.add('bg-blue-600', 'text-white');
}

// Initialize charts when analytics tab is shown
document.addEventListener('DOMContentLoaded', function() {
    // Difficulty Distribution Chart
    const difficultyCtx = document.getElementById('difficultyChart').getContext('2d');
    new Chart(difficultyCtx, {
        type: 'doughnut',
        data: {
            labels: ['Easy (1-3)', 'Medium (4-6)', 'Hard (7-10)'],
            datasets: [{
                data: [30, 45, 25],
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

    // Exercise Performance Chart
    const performanceCtx = document.getElementById('performanceChart').getContext('2d');
    new Chart(performanceCtx, {
        type: 'bar',
        data: {
            labels: ['Push Up', 'Squat', 'Plank', 'Burpee', 'Pull Up'],
            datasets: [{
                label: 'Completion Rate (%)',
                data: [85, 92, 78, 45, 60],
                backgroundColor: '#3B82F6'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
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

    // User Progress Chart
    const progressCtx = document.getElementById('progressChart').getContext('2d');
    new Chart(progressCtx, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Average Difficulty',
                data: [5.2, 5.8, 6.1, 6.2],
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
                    max: 10,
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
});
</script>
@endsection 
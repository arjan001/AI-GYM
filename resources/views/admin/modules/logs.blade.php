@extends('admin.layouts.app')

@section('title', 'System Logs - Gym Coach Admin')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">System Logs</h1>
        <p class="text-gray-300">Monitor system activities, user interactions, and error tracking</p>
    </div>

    <!-- Log Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-500 rounded-lg">
                    <i class="fas fa-list text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-blue-100 text-sm">Total Logs</p>
                    <p class="text-white text-2xl font-bold">{{ number_format($stats['total'] ?? 0) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-500 rounded-lg">
                    <i class="fas fa-check-circle text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-green-100 text-sm">Info Logs</p>
                    <p class="text-white text-2xl font-bold">{{ number_format($stats['info'] ?? 0) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-yellow-600 to-yellow-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-500 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-yellow-100 text-sm">Warnings</p>
                    <p class="text-white text-2xl font-bold">{{ number_format($stats['warn'] ?? 0) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-red-500 rounded-lg">
                    <i class="fas fa-times-circle text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-red-100 text-sm">Errors</p>
                    <p class="text-white text-2xl font-bold">{{ number_format($stats['error'] ?? 0) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Log Tabs -->
    <div class="bg-gray-800 rounded-xl p-6 mb-6">
        <div class="flex space-x-1 mb-6">
            <button class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium" onclick="showLogTab('all')">All Logs</button>
            <button class="px-4 py-2 rounded-lg bg-gray-700 text-gray-300 font-medium hover:bg-gray-600" onclick="showLogTab('errors')">Errors</button>
            <button class="px-4 py-2 rounded-lg bg-gray-700 text-gray-300 font-medium hover:bg-gray-600" onclick="showLogTab('users')">User Activity</button>
            <button class="px-4 py-2 rounded-lg bg-gray-700 text-gray-300 font-medium hover:bg-gray-600" onclick="showLogTab('system')">System</button>
        </div>

        <!-- All Logs Tab -->
        <div id="all-logs-tab" class="log-tab-content">
            <!-- Search and Filters -->
            <div class="flex flex-col md:flex-row gap-4 mb-6">
                <div class="flex-1">
                    <input type="text" placeholder="Search logs..." class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white placeholder-gray-400">
                </div>
                <select class="bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white">
                    <option>All Levels</option>
                    <option>Info</option>
                    <option>Warning</option>
                    <option>Error</option>
                    <option>Debug</option>
                </select>
                <select class="bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white">
                    <option>All Sources</option>
                    <option>WhatsApp</option>
                    <option>API</option>
                    <option>Database</option>
                    <option>System</option>
                </select>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>

            <!-- Logs Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-700 text-gray-300">
                        <tr>
                            <th class="px-4 py-3 font-medium">Timestamp</th>
                            <th class="px-4 py-3 font-medium">Level</th>
                            <th class="px-4 py-3 font-medium">Source</th>
                            <th class="px-4 py-3 font-medium">Message</th>
                            <th class="px-4 py-3 font-medium">User</th>
                            <th class="px-4 py-3 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-300">
                        @forelse(($logs ?? []) as $log)
                        @php
                            $level = strtoupper($log['level'] ?? 'INFO');
                            $levelColor = match($level){
                                'ERROR' => 'bg-red-600',
                                'WARN', 'WARNING' => 'bg-yellow-600',
                                'DEBUG' => 'bg-gray-500',
                                default => 'bg-green-600'
                            };
                        @endphp
                        <tr class="border-b border-gray-700 hover:bg-gray-700">
                            <td class="px-4 py-3">
                                <span class="text-gray-400 text-sm">{{ $log['timestamp'] ?? now()->toDateTimeString() }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="{{ $levelColor }} text-white text-xs px-2 py-1 rounded">{{ $level }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-blue-400">{{ $log['source'] ?? 'system' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-white">{{ $log['message'] ?? '-' }}</p>
                                @if(!empty($log['context']))
                                <p class="text-gray-400 text-sm">{{ is_string($log['context']) ? $log['context'] : json_encode($log['context']) }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-gray-400">{{ $log['user'] ?? '—' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex space-x-2">
                                    <button class="text-blue-400 hover:text-blue-300"><i class="fas fa-eye"></i></button>
                                    <button class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-400">No logs found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Errors Tab -->
        <div id="errors-tab" class="log-tab-content hidden">
            <div class="space-y-6">
                <!-- Error Summary -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Error Summary (Last 24 Hours)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-red-600 rounded-lg p-4">
                            <p class="text-red-100 text-sm">Database Errors</p>
                            <p class="text-white text-2xl font-bold">{{ number_format($errors24h['db'] ?? 0) }}</p>
                        </div>
                        <div class="bg-red-600 rounded-lg p-4">
                            <p class="text-red-100 text-sm">API Errors</p>
                            <p class="text-white text-2xl font-bold">{{ number_format($errors24h['api'] ?? 0) }}</p>
                        </div>
                        <div class="bg-red-600 rounded-lg p-4">
                            <p class="text-red-100 text-sm">System Errors</p>
                            <p class="text-white text-2xl font-bold">{{ number_format($errors24h['system'] ?? 0) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Errors -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Recent Errors</h3>
                    <div class="space-y-4">
                        <div class="border-l-4 border-red-500 pl-4 py-3">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white font-medium">Database connection timeout</p>
                                    <p class="text-gray-400 text-sm">2024-01-15 14:28:19</p>
                                    <p class="text-gray-300 text-sm">Failed to establish connection to MySQL database</p>
                                </div>
                                <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                    Investigate
                                </button>
                            </div>
                        </div>

                        <div class="border-l-4 border-red-500 pl-4 py-3">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white font-medium">WhatsApp API rate limit exceeded</p>
                                    <p class="text-gray-400 text-sm">2024-01-15 14:15:42</p>
                                    <p class="text-gray-300 text-sm">API calls exceeded the rate limit for the current period</p>
                                </div>
                                <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                    Investigate
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Activity Tab -->
        <div id="users-tab" class="log-tab-content hidden">
            <div class="space-y-6">
                <!-- User Activity Summary -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">User Activity Summary</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-600 rounded-lg p-4">
                            <p class="text-blue-100 text-sm">Active Sessions</p>
                            <p class="text-white text-2xl font-bold">156</p>
                        </div>
                        <div class="bg-green-600 rounded-lg p-4">
                            <p class="text-green-100 text-sm">Messages Sent</p>
                            <p class="text-white text-2xl font-bold">2,847</p>
                        </div>
                        <div class="bg-purple-600 rounded-lg p-4">
                            <p class="text-purple-100 text-sm">Exercises Completed</p>
                            <p class="text-white text-2xl font-bold">1,234</p>
                        </div>
                        <div class="bg-orange-600 rounded-lg p-4">
                            <p class="text-orange-100 text-sm">Selfies Uploaded</p>
                            <p class="text-white text-2xl font-bold">89</p>
                        </div>
                    </div>
                </div>

                <!-- User Activity Timeline -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Recent User Activities</h3>
                    <div class="space-y-4">
                        @forelse(($recentActivities ?? []) as $act)
                        <div class="flex items-center space-x-4 p-3 bg-gray-600 rounded-lg">
                            <div class="w-3 h-3 {{ $act['color'] ?? 'bg-green-500' }} rounded-full"></div>
                            <div class="flex-1">
                                <p class="text-white">{{ $act['text'] ?? '' }}</p>
                                <p class="text-gray-400 text-sm">{{ $act['ago'] ?? '' }}</p>
                            </div>
                            @if(!empty($act['badge']))
                            <span class="text-blue-400 text-sm">{{ $act['badge'] }}</span>
                            @endif
                        </div>
                        @empty
                        <div class="text-center text-gray-400">No recent activity.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- System Tab -->
        <div id="system-tab" class="log-tab-content hidden">
            <div class="space-y-6">
                <!-- System Health -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">System Health</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-white font-medium mb-3">Performance Metrics</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-300">CPU Usage</span>
                                    <span class="text-green-400">{{ $system['cpu'] ?? '—' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-300">Memory Usage</span>
                                    <span class="text-yellow-400">{{ $system['memory'] ?? '—' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-300">Disk Usage</span>
                                    <span class="text-green-400">{{ $system['disk'] ?? '—' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-300">Database Connections</span>
                                    <span class="text-green-400">{{ $system['db_connections'] ?? '—' }}</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-white font-medium mb-3">Service Status</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-300">WhatsApp Service</span>
                                    <span class="{{ ($services['whatsapp'] ?? false) ? 'text-green-400' : 'text-red-400' }}">{{ ($services['whatsapp'] ?? false) ? 'Online' : 'Down' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-300">Database Service</span>
                                    <span class="{{ ($services['database'] ?? false) ? 'text-green-400' : 'text-red-400' }}">{{ ($services['database'] ?? false) ? 'Online' : 'Down' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-300">File Storage</span>
                                    <span class="{{ ($services['storage'] ?? false) ? 'text-green-400' : 'text-red-400' }}">{{ ($services['storage'] ?? false) ? 'Online' : 'Down' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-300">Queue Workers</span>
                                    <span class="text-yellow-400">{{ $services['workers'] ?? '—' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showLogTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.log-tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('[onclick^="showLogTab"]').forEach(btn => {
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
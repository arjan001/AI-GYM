@extends('admin.layouts.app')

@section('title', 'Integrations - Gym Coach Admin')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Integrations</h1>
        <p class="text-gray-300">Manage WhatsApp, API connections, and third-party service integrations</p>
    </div>

    <!-- Integration Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-500 rounded-lg">
                    <i class="fab fa-whatsapp text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-green-100 text-sm">WhatsApp Status</p>
                    <p class="text-white text-2xl font-bold">{{ ($status['whatsapp_online'] ?? false) ? 'Connected' : 'Disconnected' }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-500 rounded-lg">
                    <i class="fas fa-plug text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-blue-100 text-sm">API Calls Today</p>
                    <p class="text-white text-2xl font-bold">{{ number_format($status['api_calls_today'] ?? 0) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-500 rounded-lg">
                    <i class="fas fa-cloud text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-purple-100 text-sm">Storage Used</p>
                    <p class="text-white text-2xl font-bold">{{ $status['storage_used_human'] ?? '—' }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-xl p-6">
            <div class="flex items-center">
                <div class="p-3 bg-orange-500 rounded-lg">
                    <i class="fas fa-sync text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-orange-100 text-sm">Last Sync</p>
                    <p class="text-white text-2xl font-bold">{{ $status['last_sync_ago'] ?? '—' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Integration Tabs -->
    <div class="bg-gray-800 rounded-xl p-6 mb-6">
        <div class="flex space-x-1 mb-6">
            <button class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium" onclick="showIntegrationTab('whatsapp')">WhatsApp</button>
            <button class="px-4 py-2 rounded-lg bg-gray-700 text-gray-300 font-medium hover:bg-gray-600" onclick="showIntegrationTab('apis')">APIs</button>
            <button class="px-4 py-2 rounded-lg bg-gray-700 text-gray-300 font-medium hover:bg-gray-600" onclick="showIntegrationTab('storage')">Storage</button>
            <button class="px-4 py-2 rounded-lg bg-gray-700 text-gray-300 font-medium hover:bg-gray-600" onclick="showIntegrationTab('webhooks')">Webhooks</button>
        </div>

        <!-- WhatsApp Integration Tab -->
        <div id="whatsapp-tab" class="integration-tab-content">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- WhatsApp Configuration -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">WhatsApp Configuration</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Webhook URL</label>
                            <input type="text" value="{{ $config['webhook_url'] ?? url('/webhook/whatsapp') }}" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">API Key</label>
                            <input type="password" value="{{ str_repeat('•', 16) }}" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Phone Number</label>
                            <input type="text" value="{{ $config['phone'] ?? '' }}" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white" readonly>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-300">Auto-reply enabled</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" {{ ($config['auto_reply'] ?? false) ? 'checked' : '' }} class="sr-only peer" disabled>
                                <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                        <div class="flex space-x-2">
                            <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
                                Test Connection
                            </button>
                            <button class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg">
                                Save Changes
                            </button>
                        </div>
                    </div>
                </div>

                <!-- WhatsApp Status -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Connection Status</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 {{ ($status['whatsapp_online'] ?? false) ? 'bg-green-500' : 'bg-red-500' }} rounded-full mr-3"></div>
                                <span class="text-white">WhatsApp Connected</span>
                            </div>
                            <span class="text-sm {{ ($status['whatsapp_online'] ?? false) ? 'text-green-400' : 'text-red-400' }}">{{ ($status['whatsapp_online'] ?? false) ? 'Online' : 'Offline' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 {{ ($status['webhook_active'] ?? false) ? 'bg-green-500' : 'bg-red-500' }} rounded-full mr-3"></div>
                                <span class="text-white">Webhook Active</span>
                            </div>
                            <span class="text-sm {{ ($status['webhook_active'] ?? false) ? 'text-green-400' : 'text-red-400' }}">{{ ($status['webhook_active'] ?? false) ? 'Receiving' : 'Down' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                                <span class="text-white">Rate Limit</span>
                            </div>
                            <span class="text-yellow-400 text-sm">{{ $status['rate_limit_used'] ?? '—' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                <span class="text-white">Message Queue</span>
                            </div>
                            <span class="text-green-400 text-sm">{{ number_format($status['queue_pending'] ?? 0) }} pending</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- WhatsApp Analytics -->
            <div class="mt-6 bg-gray-700 rounded-lg p-6">
                <h3 class="text-white text-lg font-semibold mb-4">WhatsApp Analytics</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-gray-600 rounded-lg p-4">
                        <p class="text-gray-300 text-sm">Messages Sent Today</p>
                        <p class="text-white text-2xl font-bold">{{ number_format($analytics['sent_today'] ?? 0) }}</p>
                    </div>
                    <div class="bg-gray-600 rounded-lg p-4">
                        <p class="text-gray-300 text-sm">Messages Received</p>
                        <p class="text-white text-2xl font-bold">{{ number_format($analytics['received_today'] ?? 0) }}</p>
                    </div>
                    <div class="bg-gray-600 rounded-lg p-4">
                        <p class="text-gray-300 text-sm">Delivery Rate</p>
                        <p class="text-white text-2xl font-bold">{{ $analytics['delivery_rate'] ?? '—' }}</p>
                    </div>
                    <div class="bg-gray-600 rounded-lg p-4">
                        <p class="text-gray-300 text-sm">Response Time</p>
                        <p class="text-white text-2xl font-bold">{{ $analytics['response_time'] ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- APIs Tab -->
        <div id="apis-tab" class="integration-tab-content hidden">
            <div class="space-y-6">
                <!-- API Configuration -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">API Configuration</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">API Base URL</label>
                            <input type="text" value="https://api.gymcoach.com/v1" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">API Version</label>
                            <select class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                                <option selected>v1.0</option>
                                <option>v1.1</option>
                                <option>v2.0</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Rate Limit</label>
                            <input type="number" value="1000" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Timeout (seconds)</label>
                            <input type="number" value="30" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                        </div>
                    </div>
                </div>

                <!-- API Endpoints -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">API Endpoints</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">POST /api/users</p>
                                <p class="text-gray-300 text-sm">Create new user account</p>
                            </div>
                            <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">Active</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">GET /api/sessions</p>
                                <p class="text-gray-300 text-sm">Retrieve user sessions</p>
                            </div>
                            <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">Active</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">POST /api/feedback</p>
                                <p class="text-gray-300 text-sm">Submit exercise feedback</p>
                            </div>
                            <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">Active</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">GET /api/analytics</p>
                                <p class="text-gray-300 text-sm">Get system analytics</p>
                            </div>
                            <span class="bg-yellow-600 text-white text-xs px-2 py-1 rounded">Beta</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Storage Tab -->
        <div id="storage-tab" class="integration-tab-content hidden">
            <div class="space-y-6">
                <!-- Storage Configuration -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Storage Configuration</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Storage Type</label>
                            <select class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                                <option selected>Local Storage</option>
                                <option>AWS S3</option>
                                <option>Google Cloud Storage</option>
                                <option>Azure Blob Storage</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Upload Directory</label>
                            <input type="text" value="/storage/app/public/uploads" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Max File Size (MB)</label>
                            <input type="number" value="10" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Allowed Extensions</label>
                            <input type="text" value="jpg,jpeg,png,gif,mp4,mov" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                        </div>
                    </div>
                </div>

                <!-- Storage Usage -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Storage Usage</h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-sm text-gray-300 mb-2">
                                <span>Total Storage Used</span>
                                <span>2.4 GB / 10 GB</span>
                            </div>
                            <div class="w-full bg-gray-600 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: 24%"></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-gray-600 rounded-lg p-4">
                                <p class="text-gray-300 text-sm">Exercise Media</p>
                                <p class="text-white text-xl font-bold">1.2 GB</p>
                            </div>
                            <div class="bg-gray-600 rounded-lg p-4">
                                <p class="text-gray-300 text-sm">User Selfies</p>
                                <p class="text-white text-xl font-bold">0.8 GB</p>
                            </div>
                            <div class="bg-gray-600 rounded-lg p-4">
                                <p class="text-gray-300 text-sm">System Files</p>
                                <p class="text-white text-xl font-bold">0.4 GB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Webhooks Tab -->
        <div id="webhooks-tab" class="integration-tab-content hidden">
            <div class="space-y-6">
                <!-- Webhook Configuration -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Webhook Configuration</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Webhook URL</label>
                            <input type="text" value="https://yourdomain.com/webhooks/gym-coach" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Secret Key</label>
                            <input type="password" value="••••••••••••••••" class="w-full bg-gray-600 border border-gray-500 rounded-lg px-3 py-2 text-white">
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-300">Enable webhooks</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" checked class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
                            Test Webhook
                        </button>
                    </div>
                </div>

                <!-- Webhook Events -->
                <div class="bg-gray-700 rounded-lg p-6">
                    <h3 class="text-white text-lg font-semibold mb-4">Webhook Events</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">user.created</p>
                                <p class="text-gray-300 text-sm">Triggered when a new user is created</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" checked class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">session.completed</p>
                                <p class="text-gray-300 text-sm">Triggered when a session is completed</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" checked class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">feedback.submitted</p>
                                <p class="text-gray-300 text-sm">Triggered when feedback is submitted</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-600 rounded-lg">
                            <div>
                                <p class="text-white font-medium">error.occurred</p>
                                <p class="text-gray-300 text-sm">Triggered when an error occurs</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" checked class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showIntegrationTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.integration-tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('[onclick^="showIntegrationTab"]').forEach(btn => {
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
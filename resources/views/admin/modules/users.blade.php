@extends('admin.layouts.app')

@section('title', 'Users')
@section('page-title', 'Users Management')
@section('page-description', 'Manage all users and their profiles')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-white">Users</h1>
            <p class="text-gray-400">Manage user accounts and profiles</p>
        </div>
        
        <div class="flex space-x-3">
            <button class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg flex items-center space-x-2 transition-colors">
                <i class="fas fa-filter text-gray-300"></i>
                <span class="text-gray-300">Filter</span>
            </button>
            
            <a href="{{ route('admin.users.create') }}" class="btn-primary px-4 py-2 rounded-lg flex items-center space-x-2">
                <i class="fas fa-plus text-white"></i>
                <span class="text-white">Add User</span>
            </a>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card rounded-xl p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <div class="relative">
                    <input type="text" placeholder="Search users..." class="w-full pl-10 pr-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-neon-blue">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            
            <!-- Status Filter -->
            <div>
                <select class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-neon-blue">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="pending">Pending</option>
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

    <!-- Users Table -->
    <div class="card rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-800/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <input type="checkbox" class="rounded border-gray-600 bg-gray-700 text-neon-blue focus:ring-neon-blue">
                                <span>User</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Phone</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Goal</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Activity</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Sessions</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Joined</th>
                        <th class="px-6 py-4 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($users as $user)
                    <tr class="table-row">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <input type="checkbox" class="rounded border-gray-600 bg-gray-700 text-neon-blue focus:ring-neon-blue">
                                <div class="w-10 h-10 bg-gradient-to-r from-neon-green to-neon-blue rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-white">{{ $user->name }}</div>
                                    <div class="text-sm text-gray-400">{{ $user->username ?? '@' . strtolower(str_replace(' ', '', $user->name)) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $user->phone ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs bg-neon-blue/20 text-neon-blue rounded-full">{{ $user->goal ?? 'General' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                <div class="w-16 bg-gray-700 rounded-full h-2">
                                    <div class="bg-neon-green h-2 rounded-full" style="width: {{ min(100, ($user->activity_score ?? 0)) }}%"></div>
                                </div>
                                <span class="text-sm text-gray-300">{{ $user->activity_score ?? 0 }}/100</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $user->sessions_count ?? 0 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs {{ $user->is_active ? 'bg-neon-green/20 text-neon-green' : 'bg-gray-600/20 text-gray-400' }} rounded-full">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $user->created_at->diffForHumans() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.users.show', $user) }}" class="text-neon-blue hover:text-neon-blue/80 transition-colors">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button class="text-neon-green hover:text-neon-green/80 transition-colors">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-neon-orange hover:text-neon-orange/80 transition-colors">
                                    <i class="fas fa-chart-line"></i>
                                </button>
                                <button class="text-red-400 hover:text-red-300 transition-colors">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="text-gray-400">
                                <i class="fas fa-users text-4xl mb-4"></i>
                                <p class="text-lg font-medium">No users found</p>
                                <p class="text-sm">Start by adding your first user to the system.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
    <div class="flex items-center justify-between">
        <div class="text-sm text-gray-400">
            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} results
        </div>
        
        <div class="flex items-center space-x-2">
            {{ $users->links() }}
        </div>
    </div>
    @endif
</div>
@endsection 
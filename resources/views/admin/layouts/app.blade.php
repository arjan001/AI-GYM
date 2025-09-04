<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gym Coach Admin') - Admin Dashboard</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'display': ['Orbitron', 'monospace'],
                    },
                    colors: {
                        'cyber': {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        'neon': {
                            blue: '#00d4ff',
                            purple: '#8b5cf6',
                            pink: '#ec4899',
                            green: '#10b981',
                            orange: '#f59e0b',
                        }
                    },
                    animation: {
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        glow: {
                            '0%': { boxShadow: '0 0 5px #00d4ff, 0 0 10px #00d4ff, 0 0 15px #00d4ff' },
                            '100%': { boxShadow: '0 0 10px #00d4ff, 0 0 20px #00d4ff, 0 0 30px #00d4ff' }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' }
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        .sidebar-item {
            transition: all 0.3s ease;
        }
        
        .sidebar-item:hover {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(139, 92, 246, 0.1));
            border-left: 3px solid #00d4ff;
        }
        
        .sidebar-item.active {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.2), rgba(139, 92, 246, 0.2));
            border-left: 3px solid #00d4ff;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .stat-card {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(139, 92, 246, 0.1));
            border: 1px solid rgba(0, 212, 255, 0.2);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #00d4ff, #8b5cf6);
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.3);
        }
        
        .table-row {
            transition: all 0.3s ease;
        }
        
        .table-row:hover {
            background: rgba(0, 212, 255, 0.05);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-cyber-900 to-gray-900 min-h-screen font-sans text-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-900/50 backdrop-blur-xl border-r border-gray-700/50 flex flex-col">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-700/50 flex-shrink-0">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-neon-blue to-neon-purple rounded-lg flex items-center justify-center animate-glow">
                        <i class="fas fa-dumbbell text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="font-display text-xl font-bold bg-gradient-to-r from-neon-blue to-neon-purple bg-clip-text text-transparent">
                            GYM COACH
                        </h1>
                        <p class="text-xs text-gray-400">Admin Dashboard</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="p-4 space-y-2 flex-1 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt text-neon-blue w-5"></i>
                    <span>Dashboard</span>
                </a>
                
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 py-2">Management</div>
                
                <a href="{{ route('admin.users.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="fas fa-users text-neon-green w-5"></i>
                    <span>Users</span>
                </a>
                
                <a href="{{ route('admin.exercises.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.exercises*') ? 'active' : '' }}">
                    <i class="fas fa-dumbbell text-neon-orange w-5"></i>
                    <span>Exercises</span>
                </a>
                
                <a href="{{ route('admin.media.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.media*') ? 'active' : '' }}">
                    <i class="fas fa-photo-video text-neon-pink w-5"></i>
                    <span>Media</span>
                </a>
                
                <a href="{{ route('admin.sessions.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.sessions*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt text-neon-purple w-5"></i>
                    <span>Sessions</span>
                </a>
                
                <a href="{{ route('admin.feedback.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.feedback*') ? 'active' : '' }}">
                    <i class="fas fa-comments text-neon-blue w-5"></i>
                    <span>Feedback</span>
                </a>
                
                <a href="{{ route('admin.notifications.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.notifications*') ? 'active' : '' }}">
                    <i class="fas fa-bell text-neon-yellow w-5"></i>
                    <span>Notifications</span>
                </a>
                
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 py-2">Analytics</div>
                
                <a href="{{ route('admin.analytics.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.analytics*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line text-neon-green w-5"></i>
                    <span>Analytics</span>
                </a>
                
                <a href="{{ route('admin.reports.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt text-neon-orange w-5"></i>
                    <span>Reports</span>
                </a>
                
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 py-2">System</div>
                
                <a href="{{ route('admin.settings.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                    <i class="fas fa-cog text-gray-400 w-5"></i>
                    <span>Settings</span>
                </a>
                
                <a href="{{ route('admin.logs.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.logs*') ? 'active' : '' }}">
                    <i class="fas fa-terminal text-gray-400 w-5"></i>
                    <span>Logs</span>
                </a>
                
                <a href="{{ route('admin.integrations.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.integrations*') ? 'active' : '' }}">
                    <i class="fas fa-plug text-gray-400 w-5"></i>
                    <span>Integrations</span>
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-gray-800/50 backdrop-blur-xl border-b border-gray-700/50 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-white">@yield('page-title', 'Dashboard')</h2>
                        <p class="text-sm text-gray-400">@yield('page-description', 'Welcome to your admin dashboard')</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <button class="relative p-2 text-gray-400 hover:text-white transition-colors">
                            <i class="fas fa-bell text-lg"></i>
                            <span class="absolute -top-1 -right-1 w-3 h-3 bg-neon-pink rounded-full animate-pulse"></span>
                        </button>
                        
                        <!-- User Menu -->
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-neon-blue to-neon-purple rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <div class="hidden md:block">
                                <p class="text-sm font-medium text:white">Admin User</p>
                                <p class="text-xs text-gray-400">admin@gymcoach.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Add any global JavaScript here
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize any global functionality
        });
    </script>
    
    @stack('scripts')
</body>
</html> 
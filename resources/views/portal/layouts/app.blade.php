<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Portal - @yield('title', 'Gym Coach')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<div class="min-h-screen flex">
    <aside class="w-64 bg-white border-r hidden md:block">
        <div class="p-6 border-b">
            <h1 class="text-xl font-bold">My Fitness</h1>
            <p class="text-sm text-gray-500">User Portal</p>
        </div>
        <nav class="p-4 space-y-2">
            <a href="{{ route('portal.dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('portal.dashboard') ? 'bg-gray-100 font-semibold' : '' }}">Dashboard</a>
            <a href="{{ route('portal.profile') }}" class="block px-4 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('portal.profile*') ? 'bg-gray-100 font-semibold' : '' }}">Profile</a>
            <a href="{{ route('portal.progress') }}" class="block px-4 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('portal.progress') ? 'bg-gray-100 font-semibold' : '' }}">Progress</a>
        </nav>
    </aside>

    <main class="flex-1">
        <header class="bg-white border-b p-4 flex items-center justify-between">
            <div class="md:hidden">
                <a href="{{ route('portal.dashboard') }}" class="text-lg font-semibold">My Fitness</a>
            </div>
            <div class="text-sm text-gray-500">
                @yield('header-right')
            </div>
        </header>
        <div class="p-4 md:p-8">
            @if(session('success'))
                <div class="mb-4 rounded bg-green-50 border border-green-200 text-green-800 px-4 py-2">{{ session('success') }}</div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@stack('scripts')
</body>
</html>
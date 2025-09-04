@extends('portal.layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded shadow p-4">
        <div class="text-sm text-gray-500">Total Sessions</div>
        <div class="text-2xl font-bold">{{ $totals['sessions'] }}</div>
    </div>
    <div class="bg-white rounded shadow p-4">
        <div class="text-sm text-gray-500">Total Minutes</div>
        <div class="text-2xl font-bold">{{ $totals['minutes'] }}</div>
    </div>
    <div class="bg-white rounded shadow p-4">
        <div class="text-sm text-gray-500">Exercises Done</div>
        <div class="text-2xl font-bold">{{ $totals['exercises'] }}</div>
    </div>
    <div class="bg-white rounded shadow p-4">
        <div class="text-sm text-gray-500">Feedbacks Given</div>
        <div class="text-2xl font-bold">{{ $totals['feedbacks'] }}</div>
    </div>
</div>

<div class="bg-white rounded shadow overflow-hidden">
    <div class="px-4 py-3 border-b font-semibold">Recent Sessions</div>
    <div class="divide-y">
        @forelse($recentSessions as $s)
        <div class="px-4 py-3 flex items-center justify-between">
            <div>
                <div class="font-medium">{{ \Carbon\Carbon::parse($s->date)->format('M d, Y') }}</div>
                <div class="text-sm text-gray-500">Goal: {{ ucfirst($s->goal) }} • {{ $s->exercises_count }} exercises</div>
            </div>
            <div class="text-gray-700">{{ $s->total_minutes ?? 0 }} min</div>
        </div>
        @empty
        <div class="px-4 py-6 text-center text-gray-500">No sessions yet</div>
        @endforelse
    </div>
</div>
@endsection
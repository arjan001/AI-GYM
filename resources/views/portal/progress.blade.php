@extends('portal.layouts.app')
@section('title', 'Progress')
@section('content')
<h1 class="text-2xl font-semibold mb-4">Your Progress</h1>
<div class="bg-white rounded shadow p-6">
    <canvas id="weeklyChart" height="100"></canvas>
</div>
@push('scripts')
<script>
const ctx = document.getElementById('weeklyChart').getContext('2d');
const weeklyChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Minutes per week',
            data: @json($chartData),
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59, 130, 246, 0.2)',
            tension: 0.3,
            fill: true,
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
@endpush
@endsection
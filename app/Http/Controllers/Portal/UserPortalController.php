<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Session;
use App\Models\SessionStep;
use App\Models\Feedback;

class UserPortalController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user() ?? \App\Models\User::first();

        $recentSessions = Session::where('user_id', $user->id)
            ->orderByDesc('date')
            ->limit(5)
            ->withCount(['steps as exercises_count'])
            ->get();

        $totals = [
            'sessions' => Session::where('user_id', $user->id)->count(),
            'minutes' => Session::where('user_id', $user->id)->sum('total_minutes'),
            'exercises' => SessionStep::whereHas('session', fn($q) => $q->where('user_id', $user->id))->count(),
            'feedbacks' => Feedback::whereHas('sessionStep.session', fn($q) => $q->where('user_id', $user->id))->count(),
        ];

        return view('portal.dashboard', compact('user', 'recentSessions', 'totals'));
    }

    public function profile()
    {
        $user = Auth::user() ?? \App\Models\User::first();
        return view('portal.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user() ?? \App\Models\User::first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255',
            'phone' => 'required|string|max:30',
            'sex' => 'nullable|in:male,female,other',
            'dob' => 'nullable|date',
            'height_cm' => 'nullable|numeric|min:50|max:250',
            'weight_kg' => 'nullable|numeric|min:20|max:350',
            'goal' => 'nullable|string|max:50',
            'locale' => 'nullable|string|max:5',
        ]);

        $user->update($validated);

        return redirect()->route('portal.profile')->with('success', 'Profile updated');
    }

    public function progress()
    {
        $user = Auth::user() ?? \App\Models\User::first();

        $sessions = Session::where('user_id', $user->id)
            ->orderBy('date')
            ->get(['date', 'total_minutes']);

        // Aggregate by week for chart
        $weekly = [];
        foreach ($sessions as $s) {
            $week = \Carbon\Carbon::parse($s->date)->startOfWeek()->format('Y-m-d');
            $weekly[$week] = ($weekly[$week] ?? 0) + (int) ($s->total_minutes ?? 0);
        }

        $chartLabels = array_keys($weekly);
        $chartData = array_values($weekly);

        return view('portal.progress', compact('user', 'chartLabels', 'chartData'));
    }
}
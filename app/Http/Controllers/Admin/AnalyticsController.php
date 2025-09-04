<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Session;
use App\Models\Exercise;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        // User analytics
        $userAnalytics = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'new_users_this_month' => User::whereMonth('created_at', now()->month)->count(),
            'user_growth_rate' => $this->calculateGrowthRate('users'),
            'goal_distribution' => User::selectRaw('goal, COUNT(*) as count')
                ->whereNotNull('goal')
                ->groupBy('goal')
                ->get()
        ];

        // Session analytics
        $sessionAnalytics = [
            'total_sessions' => Session::count(),
            'completed_sessions' => Session::where('status', 'completed')->count(),
            'avg_session_duration' => Session::where('status', 'completed')
                ->selectRaw('AVG(total_minutes*60) as avg_dur')
                ->value('avg_dur'),
            'completion_rate' => $this->calculateCompletionRate(),
            'daily_sessions' => Session::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('date')
                ->get()
        ];

        // Exercise analytics
        $exerciseAnalytics = [
            'total_exercises' => Exercise::count(),
            'popular_exercises' => $this->getPopularExercises(),
            'exercise_feedback' => $this->getExerciseFeedback(),
            'body_region_distribution' => Exercise::selectRaw('body_region, COUNT(*) as count')
                ->groupBy('body_region')
                ->get()
        ];

        // Engagement analytics
        $engagementAnalytics = [
            'avg_feedback_score' => Feedback::avg('difficulty_score'),
            'feedback_distribution' => $this->getFeedbackDistribution(),
            'user_retention' => $this->calculateUserRetention(),
            'session_frequency' => $this->calculateSessionFrequency()
        ];

        return view('admin.modules.analytics', compact(
            'userAnalytics',
            'sessionAnalytics', 
            'exerciseAnalytics',
            'engagementAnalytics'
        ));
    }

    private function calculateGrowthRate($table)
    {
        $currentMonth = DB::table($table)->whereMonth('created_at', now()->month)->count();
        $lastMonth = DB::table($table)->whereMonth('created_at', now()->subMonth()->month)->count();
        
        if ($lastMonth == 0) return 100;
        return round((($currentMonth - $lastMonth) / $lastMonth) * 100, 2);
    }

    private function calculateCompletionRate()
    {
        $total = Session::count();
        $completed = Session::where('status', 'completed')->count();
        
        return $total > 0 ? round(($completed / $total) * 100, 2) : 0;
    }

    private function getPopularExercises()
    {
        return DB::table('session_steps')
            ->join('exercises', 'session_steps.exercise_id', '=', 'exercises.id')
            ->selectRaw('exercises.title, COUNT(*) as usage_count')
            ->groupBy('exercises.id', 'exercises.title')
            ->orderBy('usage_count', 'desc')
            ->limit(10)
            ->get();
    }

    private function getExerciseFeedback()
    {
        return DB::table('feedback')
            ->join('session_steps', 'feedback.session_step_id', '=', 'session_steps.id')
            ->join('exercises', 'session_steps.exercise_id', '=', 'exercises.id')
            ->selectRaw('exercises.title, AVG(feedback.difficulty_score) as avg_score, COUNT(*) as feedback_count')
            ->groupBy('exercises.id', 'exercises.title')
            ->orderBy('avg_score', 'desc')
            ->limit(10)
            ->get();
    }

    private function getFeedbackDistribution()
    {
        return Feedback::selectRaw('difficulty_score, COUNT(*) as count')
            ->groupBy('difficulty_score')
            ->orderBy('difficulty_score')
            ->get();
    }

    private function calculateUserRetention()
    {
        // Users who completed sessions in the last 30 days
        $activeUsers = Session::where('created_at', '>=', now()->subDays(30))
            ->distinct('user_id')
            ->count('user_id');
        
        $totalUsers = User::count();
        
        return $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100, 2) : 0;
    }

    private function calculateSessionFrequency()
    {
        $totalSessions = Session::count();
        $uniqueUsers = Session::distinct('user_id')->count('user_id');
        
        return $uniqueUsers > 0 ? round($totalSessions / $uniqueUsers, 2) : 0;
    }
} 
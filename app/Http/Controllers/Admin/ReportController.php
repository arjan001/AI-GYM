<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Session;
use App\Models\Exercise;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.modules.reports');
    }

    public function generate(Request $request)
    {
        $type = $request->get('type', 'user_activity');
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        switch ($type) {
            case 'user_activity':
                $data = $this->generateUserActivityReport($startDate, $endDate);
                break;
            case 'session_performance':
                $data = $this->generateSessionPerformanceReport($startDate, $endDate);
                break;
            case 'exercise_popularity':
                $data = $this->generateExercisePopularityReport($startDate, $endDate);
                break;
            default:
                $data = [];
        }

        return view('admin.modules.reports', compact('data', 'type', 'startDate', 'endDate'));
    }

    private function generateUserActivityReport($startDate, $endDate)
    {
        return [
            'new_users' => User::whereBetween('created_at', [$startDate, $endDate])->count(),
            'active_users' => User::where('is_active', true)->count(),
            'user_growth' => User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy(\Illuminate\Support\Facades\DB::raw('DATE(created_at)'))
                ->orderBy('date')
                ->get(),
            'goal_distribution' => User::selectRaw('goal, COUNT(*) as count')
                ->whereNotNull('goal')
                ->groupBy('goal')
                ->get()
        ];
    }

    private function generateSessionPerformanceReport($startDate, $endDate)
    {
        return [
            'total_sessions' => Session::whereBetween('created_at', [$startDate, $endDate])->count(),
            'completed_sessions' => Session::where('status', 'completed')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count(),
            'avg_duration' => Session::where('status', 'completed')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->selectRaw('AVG(total_minutes*60) as avg_dur')
                ->value('avg_dur'),
            'session_trend' => Session::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy(\Illuminate\Support\Facades\DB::raw('DATE(created_at)'))
                ->orderBy('date')
                ->get()
        ];
    }

    private function generateExercisePopularityReport($startDate, $endDate)
    {
        return [
            'popular_exercises' => DB::table('session_steps')
                ->join('exercises', 'session_steps.exercise_id', '=', 'exercises.id')
                ->selectRaw('exercises.title, COUNT(*) as usage_count')
                ->whereBetween('session_steps.created_at', [$startDate, $endDate])
                ->groupBy('exercises.id', 'exercises.title')
                ->orderBy('usage_count', 'desc')
                ->limit(10)
                ->get(),
            'exercise_feedback' => DB::table('feedback')
                ->join('session_steps', 'feedback.session_step_id', '=', 'session_steps.id')
                ->join('exercises', 'session_steps.exercise_id', '=', 'exercises.id')
                ->selectRaw('exercises.title, AVG(feedback.difficulty_score) as avg_score')
                ->whereBetween('feedback.created_at', [$startDate, $endDate])
                ->groupBy('exercises.id', 'exercises.title')
                ->orderBy('avg_score', 'desc')
                ->get()
        ];
    }
} 
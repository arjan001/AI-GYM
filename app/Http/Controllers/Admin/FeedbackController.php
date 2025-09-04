<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\User;
use App\Models\Session;
use App\Models\Exercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        $search = $request->get('search', '');
        $rating = $request->get('rating', '');

        $query = Feedback::with(['user', 'session', 'exercise']);

        // Filter by type
        if ($type !== 'all') {
            $query->where('feedback_type', $type);
        }

        // Filter by rating
        if ($rating) {
            $query->where('difficulty_score', $rating);
        }

        // Search
        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            })->orWhereHas('exercise', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            })->orWhere('feedback_text', 'like', "%{$search}%");
        }

        $feedback = $query->latest()->paginate(20);

        // Get feedback statistics
        $stats = [
            'total_feedback' => Feedback::count(),
            'avg_rating' => round(Feedback::avg('difficulty_score'), 2),
            'positive_feedback' => Feedback::where('difficulty_score', '>=', 4)->count(),
            'negative_feedback' => Feedback::where('difficulty_score', '<=', 2)->count(),
            'rating_distribution' => $this->getRatingDistribution(),
            'recent_trend' => $this->getRecentFeedbackTrend()
        ];

        return view('admin.modules.feedback', compact('feedback', 'stats', 'type', 'search', 'rating'));
    }

    public function show(Feedback $feedback)
    {
        $feedback->load(['user', 'session', 'exercise']);
        return view('admin.modules.feedback-show', compact('feedback'));
    }

    public function respond(Request $request, Feedback $feedback)
    {
        $request->validate([
            'response' => 'required|string|max:1000'
        ]);

        $feedback->update([
            'admin_response' => $request->response,
            'responded_at' => now()
        ]);

        return redirect()->back()->with('success', 'Response sent successfully!');
    }

    public function export(Request $request)
    {
        $type = $request->get('type', 'all');
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $query = Feedback::with(['user', 'session', 'exercise'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($type !== 'all') {
            $query->where('feedback_type', $type);
        }

        $feedback = $query->get();

        $filename = "feedback_export_{$type}_{$startDate}_to_{$endDate}.csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($feedback) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID', 'User', 'Exercise', 'Session', 'Rating', 'Feedback', 'Type', 'Date'
            ]);

            // CSV data
            foreach ($feedback as $item) {
                fputcsv($file, [
                    $item->id,
                    $item->user->name ?? 'N/A',
                    $item->exercise->title ?? 'N/A',
                    $item->session->id ?? 'N/A',
                    $item->difficulty_score,
                    $item->feedback_text,
                    $item->feedback_type,
                    $item->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getRatingDistribution()
    {
        return Feedback::selectRaw('difficulty_score, COUNT(*) as count')
            ->groupBy('difficulty_score')
            ->orderBy('difficulty_score')
            ->get();
    }

    private function getRecentFeedbackTrend()
    {
        return Feedback::selectRaw('DATE(created_at) as date, COUNT(*) as count, AVG(difficulty_score) as avg_score')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
} 
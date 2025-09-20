<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Session;
use App\Models\Exercise;
use App\Models\Feedback;
use App\Services\BaileysService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get dashboard statistics
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_sessions' => Session::count(),
            'completed_sessions' => Session::where('status', 'completed')->count(),
            'total_exercises' => Exercise::count(),
            'total_feedback' => Feedback::count(),
        ];

        // Get recent activity
        $recentUsers = User::latest()->take(5)->get();
        $recentSessions = Session::with('user')->latest()->take(5)->get();
        $recentFeedback = Feedback::with(['user', 'session'])->latest()->take(5)->get();

        // Get user growth data for chart
        $userGrowth = User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();

        // Get session activity data for chart
        $sessionActivity = Session::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();

        // Get WhatsApp QR code if Baileys is enabled
        $qrCode = null;
        $baileysStatus = false;
        if (config('services.baileys.enabled', false)) {
            $baileysService = new BaileysService();
            $baileysStatus = $baileysService->isAvailable();
            if ($baileysStatus) {
                $qrCode = $baileysService->getQrCode();
            }
        }

        return view('admin.dashboard', compact(
            'stats',
            'recentUsers',
            'recentSessions',
            'recentFeedback',
            'userGrowth',
            'sessionActivity',
            'qrCode',
            'baileysStatus'
        ));
    }
} 
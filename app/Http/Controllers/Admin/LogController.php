<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        $search = $request->get('search', '');
        $date = $request->get('date', now()->format('Y-m-d'));

        $logs = $this->getLogs($type, $search, $date);
        $logStats = $this->getLogStats();

        return view('admin.modules.logs', compact('logs', 'logStats', 'type', 'search', 'date'));
    }

    private function getLogs($type, $search, $date)
    {
        $logPath = storage_path('logs/laravel.log');
        
        if (!File::exists($logPath)) {
            return collect();
        }

        $logContent = File::get($logPath);
        $lines = explode("\n", $logContent);
        
        $filteredLines = collect($lines)->filter(function ($line) use ($type, $search, $date) {
            if (empty(trim($line))) return false;
            
            // Filter by date
            if (!str_contains($line, $date)) return false;
            
            // Filter by type
            if ($type !== 'all') {
                switch ($type) {
                    case 'error':
                        if (!str_contains(strtolower($line), 'error')) return false;
                        break;
                    case 'warning':
                        if (!str_contains(strtolower($line), 'warning')) return false;
                        break;
                    case 'info':
                        if (!str_contains(strtolower($line), 'info')) return false;
                        break;
                }
            }
            
            // Filter by search
            if ($search && !str_contains(strtolower($line), strtolower($search))) {
                return false;
            }
            
            return true;
        });

        return $filteredLines->take(100)->reverse()->values();
    }

    private function getLogStats()
    {
        $logPath = storage_path('logs/laravel.log');
        
        if (!File::exists($logPath)) {
            return [
                'total_entries' => 0,
                'errors' => 0,
                'warnings' => 0,
                'info' => 0,
                'today_entries' => 0
            ];
        }

        $logContent = File::get($logPath);
        $lines = explode("\n", $logContent);
        
        $today = now()->format('Y-m-d');
        
        return [
            'total_entries' => count($lines),
            'errors' => collect($lines)->filter(fn($line) => str_contains(strtolower($line), 'error'))->count(),
            'warnings' => collect($lines)->filter(fn($line) => str_contains(strtolower($line), 'warning'))->count(),
            'info' => collect($lines)->filter(fn($line) => str_contains(strtolower($line), 'info'))->count(),
            'today_entries' => collect($lines)->filter(fn($line) => str_contains($line, $today))->count()
        ];
    }

    public function clear(Request $request)
    {
        $type = $request->get('type', 'all');
        
        if ($type === 'all') {
            File::put(storage_path('logs/laravel.log'), '');
        } else {
            // Clear specific log types (implement as needed)
        }

        return redirect()->back()->with('success', 'Logs cleared successfully!');
    }

    public function download(Request $request)
    {
        $type = $request->get('type', 'all');
        $date = $request->get('date', now()->format('Y-m-d'));
        
        $logs = $this->getLogs($type, '', $date);
        $content = $logs->implode("\n");
        
        $filename = "logs_{$type}_{$date}.txt";
        
        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }
} 
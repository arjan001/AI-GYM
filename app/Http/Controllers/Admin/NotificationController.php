<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index(Request $request)
    {
        // If notifications table is missing, return empty dataset gracefully
        if (!Schema::hasTable('notifications')) {
            $notifications = new LengthAwarePaginator([], 0, 20);
            $stats = [
                'total' => 0,
                'unread' => 0,
                'pending' => 0,
                'sent' => 0,
                'failed' => 0,
            ];
            $typeStats = [];
            $channelStats = [];

            return view('admin.modules.notifications', compact(
                'notifications', 'stats', 'typeStats', 'channelStats'
            ));
        }

        $query = Notification::with('user');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by channel
        if ($request->filled('channel')) {
            $query->where('channel', $request->channel);
        }

        // Date range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to . ' 23:59:59');
        }

        $notifications = $query->latest()->paginate(20);

        // Stats
        $stats = [
            'total' => Notification::count(),
            'unread' => Notification::unread()->count(),
            'pending' => Notification::pending()->count(),
            'sent' => Notification::sent()->count(),
            'failed' => Notification::where('status', 'failed')->count(),
        ];

        // Type counts
        $typeStats = Notification::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        // Channel counts
        $channelStats = Notification::selectRaw('channel, COUNT(*) as count')
            ->groupBy('channel')
            ->pluck('count', 'channel')
            ->toArray();

        return view('admin.modules.notifications', compact(
            'notifications',
            'stats',
            'typeStats',
            'channelStats'
        ));
    }

    public function create()
    {
        if (!Schema::hasTable('notifications')) {
            return back()->with('error', 'Notifications table not found. Please run migrations.');
        }
        $users = User::where('is_active', true)->get();
        $types = Notification::TYPES;
        $channels = Notification::CHANNELS;

        return view('admin.modules.notifications-create', compact('users', 'types', 'channels'));
    }

    public function store(Request $request)
    {
        if (!Schema::hasTable('notifications')) {
            return back()->with('error', 'Notifications table not found. Please run migrations.');
        }
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'type' => 'required|in:' . implode(',', Notification::TYPES),
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'channel' => 'required|in:' . implode(',', Notification::CHANNELS),
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $count = 0;
        foreach ($request->user_ids as $userId) {
            try {
                $user = User::find($userId);
                
                $notification = $this->notificationService->sendNotification(
                    $user,
                    $request->type,
                    $request->title,
                    $request->message,
                    $request->channel,
                    $request->scheduled_at
                );

                if ($notification) {
                    $count++;
                }
            } catch (\Exception $e) {
                Log::error('Failed to send notification', [
                    'user_id' => $userId,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return redirect()->route('admin.notifications.index')
            ->with('success', "Successfully sent {$count} notifications");
    }

    public function show(Notification $notification)
    {
        $notification->load('user');
        return view('admin.modules.notifications-show', compact('notification'));
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification deleted successfully');
    }

    public function markAsRead(Notification $notification)
    {
        $notification->markAsRead();
        return back()->with('success', 'Notification marked as read');
    }

    public function markAllAsRead()
    {
        Notification::unread()->update(['status' => 'read']);
        return back()->with('success', 'All notifications marked as read');
    }

    public function retry(Notification $notification)
    {
        try {
            $this->notificationService->sendNotification(
                $notification->user,
                $notification->type,
                $notification->title,
                $notification->message,
                $notification->channel
            );

            $notification->update(['status' => 'sent']);
            return back()->with('success', 'Notification sent successfully');
        } catch (\Exception $e) {
            Log::error('Failed to retry notification', [
                'notification_id' => $notification->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Failed to send notification: ' . $e->getMessage());
        }
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,mark-read,mark-unread',
            'notification_ids' => 'required|array|min:1',
            'notification_ids.*' => 'exists:notifications,id'
        ]);

        $count = 0;
        switch ($request->action) {
            case 'delete':
                Notification::whereIn('id', $request->notification_ids)->delete();
                $count = count($request->notification_ids);
                $message = "{$count} notifications deleted successfully";
                break;
            case 'mark-read':
                Notification::whereIn('id', $request->notification_ids)->update(['status' => 'read']);
                $count = count($request->notification_ids);
                $message = "{$count} notifications marked as read";
                break;
            case 'mark-unread':
                Notification::whereIn('id', $request->notification_ids)->update(['status' => 'unread']);
                $count = count($request->notification_ids);
                $message = "{$count} notifications marked as unread";
                break;
        }

        return back()->with('success', $message);
    }

    public function export(Request $request)
    {
        $query = Notification::with('user');

        // Apply filters
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to . ' 23:59:59');
        }

        $notifications = $query->get();

        $filename = 'notifications_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($notifications) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'ID', 'User', 'Phone', 'Type', 'Title', 'Message', 'Channel', 
                'Status', 'Created At', 'Sent At'
            ]);

            // Data
            foreach ($notifications as $notification) {
                fputcsv($file, [
                    $notification->id,
                    $notification->user->name ?? 'N/A',
                    $notification->user->phone ?? 'N/A',
                    $notification->type,
                    $notification->title,
                    $notification->message,
                    $notification->channel,
                    $notification->status,
                    $notification->created_at->format('Y-m-d H:i:s'),
                    $notification->sent_at ? $notification->sent_at->format('Y-m-d H:i:s') : 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
} 
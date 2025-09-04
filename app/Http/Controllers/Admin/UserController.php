<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Session;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $goal = $request->get('goal', '');

        $query = User::query()->withCount(['sessions']);

        // Add feedback_count via subquery join (users -> sessions -> session_steps -> feedback)
        $feedbackCountSub = DB::table('feedback')
            ->join('session_steps', 'feedback.session_step_id', '=', 'session_steps.id')
            ->join('sessions', 'session_steps.session_id', '=', 'sessions.id')
            ->whereColumn('sessions.user_id', 'users.id')
            ->selectRaw('COUNT(*)');

        $query->select('users.*')->selectSub($feedbackCountSub, 'feedback_count');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($status !== '') {
            $query->where('is_active', $status);
        }

        if ($goal) {
            $query->where('goal', $goal);
        }

        $users = $query->latest()->paginate(20);

        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'new_users_this_month' => User::whereMonth('created_at', now()->month)->count(),
            'goal_distribution' => User::selectRaw('goal, COUNT(*) as count')
                ->whereNotNull('goal')
                ->groupBy('goal')
                ->get()
        ];

        return view('admin.modules.users', compact('users', 'stats', 'search', 'status', 'goal'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:users,phone',
            'username' => 'nullable|string|unique:users,username',
            'sex' => 'required|in:male,female,other',
            'dob' => 'required|date',
            'height_cm' => 'required|numeric|min:100|max:250',
            'weight_kg' => 'required|numeric|min:30|max:300',
            'activity_score' => 'required|numeric|min:1|max:5',
            'goal' => 'required|string',
            'locale' => 'required|string|size:2',
            'is_active' => 'boolean'
        ]);

        $user = User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully!');
    }

    public function show(User $user)
    {
        $user->load(['sessions', 'consent', 'selfieAssets']);

        // Compute feedback stats via joins
        $feedbackStats = DB::table('feedback')
            ->join('session_steps', 'feedback.session_step_id', '=', 'session_steps.id')
            ->join('sessions', 'session_steps.session_id', '=', 'sessions.id')
            ->where('sessions.user_id', $user->id);
        
        $stats = [
            'total_sessions' => $user->sessions()->count(),
            'completed_sessions' => $user->sessions()->where('status', 'completed')->count(),
            'avg_session_duration' => $user->sessions()
                ->where('status', 'completed')
                ->selectRaw('AVG(COALESCE(total_duration, total_minutes*60)) as avg_dur')
                ->value('avg_dur'),
            'total_feedback' => (clone $feedbackStats)->count(),
            'avg_feedback_score' => (clone $feedbackStats)->avg('feedback.difficulty_score'),
            'last_session' => $user->sessions()->latest()->first(),
            'session_history' => $user->sessions()->latest()->take(10)->get()
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:users,phone,' . $user->id,
            'username' => 'nullable|string|unique:users,username,' . $user->id,
            'sex' => 'required|in:male,female,other',
            'dob' => 'required|date',
            'height_cm' => 'required|numeric|min:100|max:250',
            'weight_kg' => 'required|numeric|min:30|max:300',
            'activity_score' => 'required|numeric|min:1|max:5',
            'goal' => 'required|string',
            'locale' => 'required|string|size:2',
            'is_active' => 'boolean'
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully!');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully!');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        return redirect()->back()
            ->with('success', 'User status updated successfully!');
    }

    public function export(Request $request)
    {
        $users = User::query()
            ->withCount(['sessions'])
            ->select('users.*')
            ->selectSub(
                DB::table('feedback')
                    ->join('session_steps', 'feedback.session_step_id', '=', 'session_steps.id')
                    ->join('sessions', 'session_steps.session_id', '=', 'sessions.id')
                    ->whereColumn('sessions.user_id', 'users.id')
                    ->selectRaw('COUNT(*)'),
                'feedback_count'
            )
            ->get();

        $filename = 'users_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID', 'Name', 'Phone', 'Username', 'Sex', 'DOB', 'Height (cm)', 
                'Weight (kg)', 'Activity Score', 'Goal', 'Locale', 'Status', 
                'Sessions Count', 'Feedback Count', 'Created At'
            ]);

            // CSV data
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->phone,
                    $user->username,
                    $user->sex,
                    $user->dob,
                    $user->height_cm,
                    $user->weight_kg,
                    $user->activity_score,
                    $user->goal,
                    $user->locale,
                    $user->is_active ? 'Active' : 'Inactive',
                    $user->sessions_count,
                    $user->feedback_count,
                    $user->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
} 
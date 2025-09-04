<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Session;
use App\Models\User;
use App\Services\SessionEngine;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    protected $sessionEngine;
    
    public function __construct(SessionEngine $sessionEngine)
    {
        $this->sessionEngine = $sessionEngine;
    }
    
    public function index()
    {
        $sessions = Session::with(['user', 'sessionSteps'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.modules.sessions', compact('sessions'));
    }
    
    public function create()
    {
        $users = User::where('is_active', true)->get();
        return view('admin.modules.sessions-create', compact('users'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'goal' => 'required|string'
        ]);
        
        $user = User::find($validated['user_id']);
        $session = $this->sessionEngine->startSession($user, $validated['goal']);
        
        return redirect()->route('admin.sessions.index')
            ->with('success', 'Session created successfully');
    }
    
    public function show(Session $session)
    {
        $session->load(['user', 'sessionSteps.exercise', 'selfieAssets']);
        return view('admin.modules.sessions-show', compact('session'));
    }
    
    public function destroy(Session $session)
    {
        $session->delete();
        
        return redirect()->route('admin.sessions.index')
            ->with('success', 'Session deleted successfully');
    }
} 
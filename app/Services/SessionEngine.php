<?php

namespace App\Services;

use App\Models\Session;
use App\Models\SessionStep;
use App\Models\Exercise;
use App\Models\Feedback;
use Illuminate\Support\Str;

class SessionEngine
{
    public function startSession($user, $goal = null)
    {
        $session = Session::create([
            'user_id' => $user->id,
            'date' => now()->toDateString(),
            'goal' => $goal ?? $user->goal,
            'status' => 'active',
            'started_at' => now(),
        ]);

        // Generate workout plan based on user profile
        $plan = $this->generateWorkoutPlan($user, $goal ?? $user->goal);
        
        // Create session steps
        foreach ($plan as $i => $exercise) {
            SessionStep::create([
                'session_id' => $session->id,
                'exercise_id' => $exercise['exercise_id'],
                'prescribed' => json_encode($exercise['prescribed']),
                'order_index' => $i,
                'status' => 'pending',
                'current_set' => 1,
                'sets_completed' => 0,
            ]);
        }

        return $session;
    }
    
    /**
     * Generate personalized workout plan
     */
    public function generateWorkoutPlan($user, $goal)
    {
        $plan = [];
        
        // Get exercises based on goal and user level
        $exercises = $this->selectExercises($goal, $user->activity_score);
        
        // Add warm-up
        $plan[] = [
            'exercise_id' => $this->getWarmUpExercise($goal),
            'prescribed' => [
                'sets' => 1,
                'duration' => 180, // 3 minutes
                'type' => 'warmup'
            ]
        ];
        
        // Add main exercises
        foreach ($exercises as $exercise) {
            $plan[] = [
                'exercise_id' => $exercise['id'],
                'prescribed' => $exercise['prescribed']
            ];
        }
        
        // Add cool-down
        $plan[] = [
            'exercise_id' => $this->getCoolDownExercise($goal),
            'prescribed' => [
                'sets' => 1,
                'duration' => 120, // 2 minutes
                'type' => 'cooldown'
            ]
        ];
        
        return $plan;
    }

    public function selectExercises($goal, $userLevel = 5)
    {
        // Get exercises based on goal and user level
        $query = Exercise::whereJsonContains('target_goals', $goal);
        
        // Adjust difficulty based on user level
        if ($userLevel <= 3) {
            $query->where('level', 'beginner');
        } elseif ($userLevel <= 7) {
            $query->whereIn('level', ['beginner', 'intermediate']);
        } else {
            $query->whereIn('level', ['intermediate', 'advanced']);
        }
        
        $exercises = $query->inRandomOrder()->take(4)->get();
        
        $result = [];
        foreach ($exercises as $exercise) {
            $result[] = [
                'id' => $exercise->id,
                'prescribed' => $this->calculatePrescription($exercise, $userLevel)
            ];
        }
        
        return $result;
    }
    
    /**
     * Calculate exercise prescription based on user level
     */
    protected function calculatePrescription($exercise, $userLevel)
    {
        $baseSets = 3;
        $baseReps = 10;
        $baseRest = 60;
        
        // Adjust based on user level
        if ($userLevel <= 3) {
            $sets = max(2, $baseSets - 1);
            $reps = max(8, $baseReps - 2);
            $rest = $baseRest + 30;
        } elseif ($userLevel >= 8) {
            $sets = $baseSets + 1;
            $reps = $baseReps + 2;
            $rest = max(45, $baseRest - 15);
        } else {
            $sets = $baseSets;
            $reps = $baseReps;
            $rest = $baseRest;
        }
        
        return [
            'sets' => $sets,
            'reps' => $reps,
            'rest_sec' => $rest,
            'type' => 'strength'
        ];
    }
    
    /**
     * Get warm-up exercise for goal
     */
    protected function getWarmUpExercise($goal)
    {
        $warmUpMap = [
            'strength' => 'Dynamic Stretching',
            'mobility' => 'Joint Mobility',
            'fat loss' => 'Light Cardio',
            'rehab' => 'Gentle Stretching'
        ];
        
        $warmUpName = $warmUpMap[$goal] ?? 'General Warm-up';
        
        // Try to find existing exercise or create placeholder
        $exercise = Exercise::where('name', 'like', "%{$warmUpName}%")->first();
        
        return $exercise ? $exercise->id : 1; // Default to first exercise if not found
    }
    
    /**
     * Get cool-down exercise for goal
     */
    protected function getCoolDownExercise($goal)
    {
        $coolDownMap = [
            'strength' => 'Static Stretching',
            'mobility' => 'Deep Stretching',
            'fat loss' => 'Light Stretching',
            'rehab' => 'Recovery Stretching'
        ];
        
        $coolDownName = $coolDownMap[$goal] ?? 'General Cool-down';
        
        // Try to find existing exercise or create placeholder
        $exercise = Exercise::where('name', 'like', "%{$coolDownName}%")->first();
        
        return $exercise ? $exercise->id : 1; // Default to first exercise if not found
    }

    public function adaptPrescription($prescribed, $score)
    {
        $sets = $prescribed['sets'] ?? 3;
        $reps = $prescribed['reps'] ?? 10;
        $rest = $prescribed['rest_sec'] ?? 60;

        if ($score >= 8) {
            $reps = max(6, round($reps * 0.8));
            $rest = $rest + 15;
        } elseif ($score <= 4) {
            $reps = min(15, round($reps * 1.1));
            $rest = max(30, $rest - 15);
        }

        return [
            'sets' => $sets,
            'reps' => $reps,
            'rest_sec' => $rest,
        ];
    }

    public function recordFeedback($step, $score, $notes = null)
    {
        $fb = Feedback::create([
            'session_step_id' => $step->id,
            'difficulty_score' => $score,
            'reps_done' => $step->prescribed['reps'],
            'notes' => $notes,
        ]);

        $newPrescribed = $this->adaptPrescription($step->prescribed, $score);
        $step->update(['prescribed' => $newPrescribed]);

        return $fb;
    }
    
    /**
     * Get current exercise for user
     */
    public function getCurrentExercise($userId)
    {
        $session = Session::where('user_id', $userId)
            ->where('status', 'active')
            ->latest('started_at')
            ->first();
            
        if (!$session) {
            return null;
        }
        
        $currentStep = SessionStep::where('session_id', $session->id)
            ->where('status', 'in_progress')
            ->first();
            
        if (!$currentStep) {
            // Get first pending step
            $currentStep = SessionStep::where('session_id', $session->id)
                ->where('status', 'pending')
                ->orderBy('order_index')
                ->first();
        }
        
        if (!$currentStep) {
            return null;
        }
        
        $exercise = Exercise::find($currentStep->exercise_id);
        
        return [
            'step' => $currentStep,
            'exercise' => $exercise,
            'session' => $session
        ];
    }
    
    /**
     * Start next exercise
     */
    public function startNextExercise($userId)
    {
        $current = $this->getCurrentExercise($userId);
        
        if (!$current) {
            return null;
        }
        
        $step = $current['step'];
        $step->status = 'in_progress';
        $step->started_at = now();
        $step->save();
        
        return $current;
    }
    
    /**
     * Complete current set
     */
    public function completeSet($userId, $feedbackScore = null)
    {
        $current = $this->getCurrentExercise($userId);
        
        if (!$current) {
            return null;
        }
        
        $step = $current['step'];
        $step->sets_completed++;
        
        // Record feedback if provided
        if ($feedbackScore !== null) {
            $this->recordFeedback($step, $feedbackScore);
        }
        
        // Check if all sets completed
        $prescribed = json_decode($step->prescribed, true);
        if ($step->sets_completed >= $prescribed['sets']) {
            $step->status = 'completed';
            $step->completed_at = now();
        }
        
        $step->save();
        
        return $current;
    }
    
    /**
     * End session
     */
    public function endSession($userId)
    {
        $session = Session::where('user_id', $userId)
            ->where('status', 'active')
            ->latest('started_at')
            ->first();
            
        if (!$session) {
            return null;
        }
        
        $session->status = 'completed';
        $session->completed_at = now();
        $session->total_duration = now()->diffInSeconds($session->started_at);
        $session->save();
        
        return $session;
    }
    
    /**
     * Get session progress
     */
    public function getSessionProgress($userId)
    {
        $session = Session::where('user_id', $userId)
            ->where('status', 'active')
            ->latest('started_at')
            ->first();
            
        if (!$session) {
            return null;
        }
        
        $totalSteps = SessionStep::where('session_id', $session->id)->count();
        $completedSteps = SessionStep::where('session_id', $session->id)
            ->where('status', 'completed')
            ->count();
            
        $progress = $totalSteps > 0 ? ($completedSteps / $totalSteps) * 100 : 0;
        
        return [
            'session' => $session,
            'total_steps' => $totalSteps,
            'completed_steps' => $completedSteps,
            'progress_percentage' => round($progress, 1)
        ];
    }
} 
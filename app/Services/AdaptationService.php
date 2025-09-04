<?php

namespace App\Services;

use App\Models\SessionStep;
use App\Models\Exercise;

class AdaptationService
{
    /**
     * Adapt exercise prescription based on user feedback
     */
    public function adaptExercise($sessionStepId, $feedbackScore, $userLevel)
    {
        $step = SessionStep::with('exercise')->find($sessionStepId);
        if (!$step) return false;
        
        $currentPrescription = $step->prescribed;
        $adapted = $this->calculateAdaptation($currentPrescription, $feedbackScore, $userLevel);
        
        $step->update([
            'prescribed' => $adapted,
            'feedback_score' => $feedbackScore
        ]);
        
        return $adapted;
    }
    
    /**
     * Calculate adapted prescription
     */
    protected function calculateAdaptation($current, $feedbackScore, $userLevel)
    {
        $adapted = $current;
        
        if ($feedbackScore <= 3) {
            // Too hard - reduce difficulty
            $adapted['reps'] = max(5, $current['reps'] - 2);
            $adapted['rest_sec'] = min(120, $current['rest_sec'] + 15);
        } elseif ($feedbackScore >= 8) {
            // Too easy - increase difficulty
            $adapted['reps'] = min(20, $current['reps'] + 2);
            $adapted['rest_sec'] = max(30, $current['rest_sec'] - 10);
        }
        
        return $adapted;
    }
    
    /**
     * Suggest alternative exercise if current is too difficult
     */
    public function suggestAlternative($currentExerciseId, $goal, $userLevel)
    {
        $current = Exercise::find($currentExerciseId);
        $alternatives = Exercise::where('id', '!=', $currentExerciseId)
            ->whereJsonContains('target_goals', $goal)
            ->where('level', 'beginner')
            ->inRandomOrder()
            ->take(3)
            ->get();
            
        return $alternatives;
    }
} 
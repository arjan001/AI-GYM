<?php

namespace App\Services;

use App\Models\ConversationState;
use App\Models\User;

class ConversationStateService
{
    /**
     * Get or create conversation state for user
     */
    public function getState($userId)
    {
        $state = ConversationState::where('user_id', $userId)->first();
        
        if (!$state) {
            $state = ConversationState::create([
                'user_id' => $userId,
                'current_state' => 'start',
                'context' => [],
                'state_changed_at' => now()
            ]);
        }
        
        return $state;
    }
    
    /**
     * Update conversation state
     */
    public function updateState($userId, $newState, $context = [])
    {
        $state = $this->getState($userId);
        
        $state->update([
            'current_state' => $newState,
            'context' => array_merge($state->context ?? [], $context),
            'state_changed_at' => now()
        ]);
        
        return $state;
    }
    
    /**
     * Get state-specific data
     */
    public function getStateData($userId, $key = null)
    {
        $state = $this->getState($userId);
        $context = $state->context ?? [];
        
        if ($key) {
            return $context[$key] ?? null;
        }
        
        return $context;
    }
    
    /**
     * Set state-specific data
     */
    public function setStateData($userId, $key, $value)
    {
        $state = $this->getState($userId);
        $context = $state->context ?? [];
        $context[$key] = $value;
        
        $state->update(['context' => $context]);
        return $state;
    }
    
    /**
     * Check if user can transition to state
     */
    public function canTransitionTo($currentState, $targetState)
    {
        $allowedTransitions = [
            'start' => ['consent', 'menu'],
            'consent' => ['locale', 'menu'],
            'locale' => ['goal', 'menu'],
            'goal' => ['nickname', 'menu'],
            'nickname' => ['sex', 'menu'],
            'sex' => ['dob', 'menu'],
            'dob' => ['height', 'menu'],
            'height' => ['weight', 'menu'],
            'weight' => ['activity', 'menu'],
            'activity' => ['selfie_menu', 'menu'],
            'selfie_menu' => ['selfie_wait', 'plan_preview', 'menu'],
            'selfie_wait' => ['plan_preview', 'menu'],
            'plan_preview' => ['in_session', 'menu'],
            'in_session' => ['ask_feedback', 'end_session', 'menu'],
            'ask_feedback' => ['adapt_next', 'end_session', 'menu'],
            'adapt_next' => ['in_session', 'end_session', 'menu'],
            'end_session' => ['menu', 'start'],
            'menu' => ['in_session', 'plan_preview', 'start'],
            'paused' => ['in_session', 'menu'],
            'unknown' => ['start', 'menu']
        ];
        
        return in_array($targetState, $allowedTransitions[$currentState] ?? []);
    }
} 
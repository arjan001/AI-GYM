<?php

namespace App\Services;

use App\Models\User;
use App\Models\ConversationState;
use App\Models\Session;
use App\Models\Exercise;
use App\Models\PlanTemplate;
use App\Services\SessionEngine;
use App\Services\MessageTemplates;
use App\Services\BaileysService;
use App\Services\WhatsAppBusinessApiService;
use App\Services\AIImageService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class WhatsAppService
{
    protected $sessionEngine;
    protected $baileysService;
    protected $whatsappApiService;
    protected $aiImageService;
    
    public function __construct(SessionEngine $sessionEngine, BaileysService $baileysService, WhatsAppBusinessApiService $whatsappApiService, AIImageService $aiImageService)
    {
        $this->sessionEngine = $sessionEngine;
        $this->baileysService = $baileysService;
        $this->whatsappApiService = $whatsappApiService;
        $this->aiImageService = $aiImageService;
    }
    
    /**
     * Process incoming WhatsApp message
     */
    public function processMessage($phone, $message, $messageType = 'text', $mediaUrl = null)
    {
        try {
            // Find or create user
            $user = $this->findOrCreateUser($phone);
            
            // Get current conversation state
            $state = $this->getConversationState($user);
            
            // Process message based on state
            $response = $this->handleMessageByState($user, $state, $message, $messageType, $mediaUrl);
            
            // Update conversation state
            $this->updateConversationState($user, $state);
            
            return $response;
            
        } catch (\Exception $e) {
            Log::error('WhatsApp message processing error: ' . $e->getMessage(), [
                'phone' => $phone,
                'message' => $message,
                'error' => $e->getTraceAsString()
            ]);
            
            return $this->getErrorMessage();
        }
    }
    
    /**
     * Find or create user by phone number
     */
    protected function findOrCreateUser($phone)
    {
        $user = User::where('phone', $phone)->first();
        
        if (!$user) {
            $user = User::create([
                'phone' => $phone,
                'username' => 'user_' . substr($phone, -4),
                'locale' => 'en',
                'is_active' => true
            ]);
            
            Log::info('New user created via WhatsApp', ['phone' => $phone, 'user_id' => $user->id]);
        }
        
        return $user;
    }
    
    /**
     * Get current conversation state
     */
    protected function getConversationState($user)
    {
        $state = ConversationState::where('user_id', $user->id)->first();
        
        if (!$state) {
            $state = ConversationState::create([
                'user_id' => $user->id,
                'state' => 'start',
                'context' => [],
                'state_changed_at' => now()
            ]);
        }
        
        return $state;
    }
    
    /**
     * Handle message based on current state
     */
    protected function handleMessageByState($user, $state, $message, $messageType, $mediaUrl)
    {
        $currentState = $state->state;
        $context = $state->context ?? [];
        
        switch ($currentState) {
            case 'start':
                return $this->handleStartState($user, $state, $message);
            case 'consent':
                return $this->handleConsentState($user, $state, $message);
            case 'locale':
                return $this->handleLocaleState($user, $state, $message);
            case 'goal':
                return $this->handleGoalState($user, $state, $message);
            case 'nickname':
                return $this->handleNicknameState($user, $state, $message);
            case 'sex':
                return $this->handleSexState($user, $state, $message);
            case 'dob':
                return $this->handleDobState($user, $state, $message);
            case 'height':
                return $this->handleHeightState($user, $state, $message);
            case 'weight':
                return $this->handleWeightState($user, $state, $message);
            case 'activity':
                return $this->handleActivityState($user, $state, $message);
            case 'selfie_menu':
                return $this->handleSelfieMenuState($user, $state, $message);
            case 'selfie_wait':
                return $this->handleSelfieWaitState($user, $state, $message, $mediaUrl);
            case 'plan_preview':
                return $this->handlePlanPreviewState($user, $state, $message);
            case 'in_session':
                return $this->handleInSessionState($user, $state, $message);
            case 'exercise_image_generation':
                return $this->handleExerciseImageGenerationState($user, $state, $message);
            case 'ask_feedback':
                return $this->handleAskFeedbackState($user, $state, $message);
            case 'adapt_next':
                return $this->handleAdaptNextState($user, $state, $message);
            case 'end_session':
                return $this->handleEndSessionState($user, $state, $message);
            case 'menu':
                return $this->handleMenuState($user, $state, $message);
            case 'paused':
                return $this->handlePausedState($user, $state, $message);
            default:
                return $this->handleUnknownState($user, $state, $message);
        }
    }
    
    /**
     * Handle start state - first interaction
     */
    protected function handleStartState($user, $state, $message)
    {
        $response = MessageTemplates::get('start', $user->locale);
        
        if (in_array(strtolower(trim($message)), ['yes', 'y', 'ok', 'sure'])) {
            $state->state = 'consent';
            $state->context = [];
            $state->state_changed_at = now();
            return MessageTemplates::get('consent', $user->locale);
        }
        
        return $response;
    }
    
    /**
     * Handle consent state
     */
    protected function handleConsentState($user, $state, $message)
    {
        if (in_array(strtolower(trim($message)), ['yes', 'y', 'ok', 'accept', 'agree'])) {
            $state->state = 'locale';
            $state->context = [];
            $state->state_changed_at = now();
            return MessageTemplates::get('locale', $user->locale);
        }
        
        return MessageTemplates::get('consent', $user->locale);
    }
    
    /**
     * Handle locale state
     */
    protected function handleLocaleState($user, $state, $message)
    {
        $locale = strtolower(trim($message));
        
        if (in_array($locale, ['en', 'nl'])) {
            $user->locale = $locale;
            $user->save();
            
            $state->state = 'goal';
            $state->context = [];
            $state->state_changed_at = now();
            return MessageTemplates::get('goal', $locale);
        }
        
        return MessageTemplates::get('locale', $user->locale);
    }
    
    /**
     * Handle goal state
     */
    protected function handleGoalState($user, $state, $message)
    {
        $goal = strtolower(trim($message));
        $validGoals = ['strength', 'mobility', 'fat loss', 'rehab', 'fat_loss'];
        
        if (in_array($goal, $validGoals)) {
            // Normalize goal name
            if ($goal === 'fat_loss') $goal = 'fat loss';
            
            $state->state = 'nickname';
            $state->context = ['goal' => $goal];
            $state->state_changed_at = now();
            return MessageTemplates::get('nickname', $user->locale);
        }
        
        return MessageTemplates::get('goal', $user->locale);
    }
    
    /**
     * Handle nickname state
     */
    protected function handleNicknameState($user, $state, $message)
    {
        $nickname = trim($message);
        
        // Basic validation: 3-32 characters, alphanumeric only
        if (strlen($nickname) >= 3 && strlen($nickname) <= 32 && preg_match('/^[a-zA-Z0-9]+$/', $nickname)) {
            // Check if username is unique
            $existingUser = User::where('username', $nickname)->first();
            if ($existingUser && $existingUser->id !== $user->id) {
                return "Username already taken. Please choose another one.";
            }
            
            $user->username = $nickname;
            $user->save();
            
            $state->state = 'sex';
            $state->context = array_merge($state->context ?? [], ['nickname' => $nickname]);
            $state->state_changed_at = now();
            return MessageTemplates::get('sex', $user->locale);
        }
        
        return "Please choose a nickname with 3-32 letters and numbers only.";
    }
    
    /**
     * Handle sex state
     */
    protected function handleSexState($user, $state, $message)
    {
        $sex = strtolower(trim($message));
        $validSexes = ['male', 'female', 'other', 'm', 'f', 'o'];
        
        if (in_array($sex, $validSexes)) {
            // Normalize sex
            if ($sex === 'm') $sex = 'male';
            elseif ($sex === 'f') $sex = 'female';
            elseif ($sex === 'o') $sex = 'other';
            
            $user->sex = $sex;
            $user->save();
            
            $state->state = 'dob';
            $state->context = array_merge($state->context ?? [], ['sex' => $sex]);
            $state->state_changed_at = now();
            return MessageTemplates::get('dob', $user->locale);
        }
        
        return MessageTemplates::get('sex', $user->locale);
    }
    
    /**
     * Handle date of birth state
     */
    protected function handleDobState($user, $state, $message)
    {
        $dob = trim($message);
        
        // Try to parse different date formats
        $date = null;
        $formats = ['Y m d', 'd m Y', 'Y-m-d', 'd-m-Y'];
        
        foreach ($formats as $format) {
            $date = \DateTime::createFromFormat($format, $dob);
            if ($date) break;
        }
        
        if ($date) {
            $age = $date->diff(new \DateTime())->y;
            if ($age >= 13 && $age <= 90) {
                $user->dob = $date->format('Y-m-d');
                $user->save();
                
                $state->state = 'height';
                $state->context = array_merge($state->context ?? [], ['dob' => $user->dob]);
                $state->state_changed_at = now();
                return MessageTemplates::get('height', $user->locale);
            }
        }
        
        return MessageTemplates::get('dob', $user->locale);
    }
    
    /**
     * Handle height state
     */
    protected function handleHeightState($user, $state, $message)
    {
        $height = (int) trim($message);
        
        if ($height >= 120 && $height <= 230) {
            $user->height_cm = $height;
            $user->save();
            
            $state->state = 'weight';
            $state->context = array_merge($state->context ?? [], ['height_cm' => $height]);
            $state->state_changed_at = now();
            return MessageTemplates::get('weight', $user->locale);
        }
        
        return MessageTemplates::get('height', $user->locale);
    }
    
    /**
     * Handle weight state
     */
    protected function handleWeightState($user, $state, $message)
    {
        $weight = (int) trim($message);
        
        if ($weight >= 35 && $weight <= 250) {
            $user->weight_kg = $weight;
            $user->save();
            
            $state->state = 'activity';
            $state->context = array_merge($state->context ?? [], ['weight_kg' => $weight]);
            $state->state_changed_at = now();
            return MessageTemplates::get('activity', $user->locale);
        }
        
        return MessageTemplates::get('weight', $user->locale);
    }
    
    /**
     * Handle activity state
     */
    protected function handleActivityState($user, $state, $message)
    {
        $activity = (int) trim($message);
        
        if ($activity >= 1 && $activity <= 10) {
            $user->activity_score = $activity;
            $user->save();
            
            $state->state = 'selfie_menu';
            $state->context = array_merge($state->context ?? [], ['activity_score' => $activity]);
            $state->state_changed_at = now();
            return MessageTemplates::get('selfie_menu', $user->locale);
        }
        
        return MessageTemplates::get('activity', $user->locale);
    }
    
    /**
     * Handle selfie menu state
     */
    protected function handleSelfieMenuState($user, $state, $message)
    {
        if (in_array(strtolower(trim($message)), ['yes', 'y', 'ok', 'sure'])) {
            $state->state = 'selfie_wait';
            $state->context = array_merge($state->context ?? [], ['selfie_requested' => true]);
            $state->state_changed_at = now();
            return MessageTemplates::get('selfie_wait', $user->locale);
        } elseif (in_array(strtolower(trim($message)), ['no', 'n', 'skip'])) {
            $state->state = 'plan_preview';
            $state->context = array_merge($state->context ?? [], ['selfie_requested' => false]);
            $state->state_changed_at = now();
            return $this->generatePlanPreview($user, $state);
        }
        
        return MessageTemplates::get('selfie_menu', $user->locale);
    }
    
    /**
     * Handle selfie wait state
     */
    protected function handleSelfieWaitState($user, $state, $message, $mediaUrl)
    {
        if ($mediaUrl && $message === 'skip') {
            // Handle selfie upload here
            // For now, just move to plan preview
            $state->state = 'plan_preview';
            $state->context = array_merge($state->context ?? [], ['selfie_uploaded' => true]);
            $state->state_changed_at = now();
            return $this->generatePlanPreview($user, $state);
        }
        
        return MessageTemplates::get('selfie_wait', $user->locale);
    }
    
    /**
     * Handle plan preview state
     */
    protected function handlePlanPreviewState($user, $state, $message)
    {
        if (in_array(strtolower(trim($message)), ['ready', 'start', 'go', 'yes'])) {
            $state->state = 'in_session';
            $state->context = array_merge($state->context ?? [], ['session_started' => true]);
            $state->state_changed_at = now();
            return $this->startWorkoutSession($user, $state);
        } elseif (in_array(strtolower(trim($message)), ['change', 'change goal', 'goal'])) {
            $state->state = 'goal';
            $state->context = [];
            $state->state_changed_at = now();
            return MessageTemplates::get('goal', $user->locale);
        }
        
        return $this->generatePlanPreview($user, $state);
    }
    
    /**
     * Handle in session state
     */
    protected function handleInSessionState($user, $state, $message)
    {
        // Check if user mentioned an exercise
        $exerciseMentioned = $this->detectExerciseMention($message);
        
        if ($exerciseMentioned) {
            // Check if user has uploaded a selfie
            $selfiePath = $this->getUserSelfiePath($user);
            
            if ($selfiePath && $this->aiImageService->isAvailable()) {
                // Generate AI exercise image
                $state->state = 'exercise_image_generation';
                $state->context = array_merge($state->context ?? [], [
                    'exercise_mentioned' => $exerciseMentioned,
                    'selfie_path' => $selfiePath
                ]);
                $state->state_changed_at = now();
                
                return "🎨 Generating a personalized exercise illustration for you! This will take a moment...";
            } else {
                return "💡 I can create a personalized exercise illustration for you! Please upload a selfie first by typing 'selfie' or 'photo'.";
            }
        }
        
        // Handle other session commands
        if (in_array(strtolower(trim($message)), ['help', 'menu', 'options'])) {
            return $this->getSessionHelpMessage($user->locale);
        }
        
        if (in_array(strtolower(trim($message)), ['pause', 'stop', 'break'])) {
            $state->state = 'paused';
            $state->state_changed_at = now();
            return "⏸️ Session paused. Type 'resume' to continue or 'menu' for options.";
        }
        
        // Default session response
        return "Session in progress. You can mention exercises like 'pushups', 'squats', or 'planks' for personalized illustrations!";
    }
    
    /**
     * Handle exercise image generation state
     */
    protected function handleExerciseImageGenerationState($user, $state, $message)
    {
        try {
            $exerciseMentioned = $state->context['exercise_mentioned'] ?? null;
            $selfiePath = $state->context['selfie_path'] ?? null;
            
            if (!$exerciseMentioned || !$selfiePath) {
                $state->state = 'in_session';
                $state->state_changed_at = now();
                return "❌ Error generating image. Please try again.";
            }
            
            // Generate AI image
            $imageResult = $this->aiImageService->generateExerciseImage(
                $exerciseMentioned,
                $selfiePath,
                $user->id
            );
            
            if ($imageResult['success']) {
                // Send the generated image via WhatsApp
                $this->sendMedia($user->phone, $imageResult['image_url'], 'image', 
                    "🎨 Here's your personalized {$exerciseMentioned} illustration!");
                
                $state->state = 'in_session';
                $state->state_changed_at = now();
                return "✅ Your personalized exercise illustration has been sent! Continue with your workout.";
            } else {
                $state->state = 'in_session';
                $state->state_changed_at = now();
                return "❌ Sorry, I couldn't generate the image right now. Please try again later.";
            }
        } catch (\Exception $e) {
            Log::error('AI Image Generation Error: ' . $e->getMessage());
            $state->state = 'in_session';
            $state->state_changed_at = now();
            return "❌ Error generating image. Please try again.";
        }
    }
    
    /**
     * Handle ask feedback state
     */
    protected function handleAskFeedbackState($user, $state, $message)
    {
        $score = (int) trim($message);
        
        if ($score >= 1 && $score <= 10) {
            $state->state = 'adapt_next';
            $state->context = array_merge($state->context ?? [], ['last_feedback' => $score]);
            $state->state_changed_at = now();
            return $this->adaptNextExercise($user, $state, $score);
        }
        
        return "Please reply with a number from 1 to 10 (1=easy, 10=very hard).";
    }
    
    /**
     * Handle adapt next state
     */
    protected function handleAdaptNextState($user, $state, $message)
    {
        // Move to next exercise or end session
        return $this->moveToNextExercise($user, $state);
    }
    
    /**
     * Handle end session state
     */
    protected function handleEndSessionState($user, $state, $message)
    {
        $state->state = 'menu';
        $state->context = array_merge($state->context ?? [], ['session_ended' => true]);
        $state->state_changed_at = now();
        return MessageTemplates::get('end_session', $user->locale, [
            'minutes' => $state->context['total_minutes'] ?? 0,
            'trainer_name' => $user->username
        ]);
    }
    
    /**
     * Handle menu state
     */
    protected function handleMenuState($user, $state, $message)
    {
        $choice = trim($message);
        
        switch ($choice) {
            case '1':
            case 'start':
                $state->state = 'plan_preview';
                $state->context = [];
                $state->state_changed_at = now();
                return $this->generatePlanPreview($user, $state);
            case '2':
            case 'goal':
                $state->state = 'goal';
                $state->context = [];
                $state->state_changed_at = now();
                return MessageTemplates::get('goal', $user->locale);
            case '3':
            case 'profile':
                return $this->showUserProfile($user);
            case '4':
            case 'selfie':
                $state->state = 'selfie_wait';
                $state->context = array_merge($state->context ?? [], ['selfie_requested' => true]);
                $state->state_changed_at = now();
                return MessageTemplates::get('selfie_wait', $user->locale);
            case '5':
            case 'reset':
                // Reset trainer to default
                return "Trainer reset to default. Type menu for options.";
            case '6':
            case 'pause':
                $state->state = 'paused';
                $state->context = array_merge($state->context ?? [], ['paused_at' => now()]);
                $state->state_changed_at = now();
                return "Session paused. Type start to resume.";
            default:
                return MessageTemplates::get('menu', $user->locale);
        }
    }
    
    /**
     * Handle paused state
     */
    protected function handlePausedState($user, $state, $message)
    {
        if (in_array(strtolower(trim($message)), ['start', 'resume', 'go'])) {
            // Check if profile is complete
            if ($this->isProfileComplete($user)) {
                $state->state = 'plan_preview';
                $state->context = [];
                $state->state_changed_at = now();
                return $this->generatePlanPreview($user, $state);
            } else {
                $state->state = 'goal';
                $state->context = [];
                $state->state_changed_at = now();
                return MessageTemplates::get('goal', $user->locale);
            }
        }
        
        return "Session paused. Type start to resume.";
    }
    
    /**
     * Generate plan preview message
     */
    protected function generatePlanPreview($user, $state)
    {
        $goal = $state->context['goal'] ?? 'strength';
        $locale = $user->locale;
        
        return MessageTemplates::get('plan_preview', $locale);
    }
    
    /**
     * Start workout session
     */
    protected function startWorkoutSession($user, $state)
    {
        try {
            // Start session using SessionEngine
            $session = $this->sessionEngine->startSession($user, $state->context['goal'] ?? null);
            
            // Get first exercise
            $current = $this->sessionEngine->startNextExercise($user->id);
            
            if (!$current) {
                return "Error starting workout session. Please try again.";
            }
            
            $exercise = $current['exercise'];
            $prescribed = json_decode($current['step']->prescribed, true);
            
            // Format exercise message
            $message = MessageTemplates::get('exercise_card', $user->locale, [
                'exercise_name' => $exercise->name ?? 'Exercise',
                'sets' => $prescribed['sets'] ?? 3,
                'reps' => $prescribed['reps'] ?? 10,
                'rest' => $prescribed['rest_sec'] ?? 60,
                'tip' => $exercise->tip ?? 'Focus on proper form'
            ]);
            
            // Update state to ask for feedback
            $state->state = 'ask_feedback';
            $state->context = array_merge($state->context ?? [], [
                'session_id' => $session->id,
                'current_step_id' => $current['step']->id,
                'exercise_name' => $exercise->name
            ]);
            $state->state_changed_at = now();
            
            return $message;
            
        } catch (\Exception $e) {
            Log::error('Error starting workout session: ' . $e->getMessage());
            return "Error starting workout session. Please try again.";
        }
    }
    
    /**
     * Adapt next exercise based on feedback
     */
    protected function adaptNextExercise($user, $state, $score)
    {
        try {
            // Complete current set with feedback
            $current = $this->sessionEngine->completeSet($user->id, $score);
            
            if (!$current) {
                return "Error processing feedback. Please try again.";
            }
            
            $step = $current['step'];
            $prescribed = json_decode($step->prescribed, true);
            
            // Check if all sets completed
            if ($step->sets_completed >= $prescribed['sets']) {
                // Move to next exercise
                $next = $this->sessionEngine->startNextExercise($user->id);
                
                if (!$next) {
                    // Session completed
                    $this->sessionEngine->endSession($user->id);
                    $state->state = 'end_session';
                    $state->context = array_merge($state->context ?? [], [
                        'total_minutes' => round(now()->diffInSeconds($current['session']->started_at) / 60)
                    ]);
                    $state->state_changed_at = now();
                    
                    return MessageTemplates::get('end_session', $user->locale, [
                        'minutes' => $state->context['total_minutes'],
                        'trainer_name' => $user->username
                    ]);
                }
                
                // Show next exercise
                $exercise = $next['exercise'];
                $nextPrescribed = json_decode($next['step']->prescribed, true);
                
                $state->state = 'ask_feedback';
                $state->context = array_merge($state->context ?? [], [
                    'current_step_id' => $next['step']->id,
                    'exercise_name' => $exercise->name
                ]);
                $state->state_changed_at = now();
                
                return MessageTemplates::get('exercise_card', $user->locale, [
                    'exercise_name' => $exercise->name ?? 'Exercise',
                    'sets' => $nextPrescribed['sets'] ?? 3,
                    'reps' => $nextPrescribed['reps'] ?? 10,
                    'rest' => $nextPrescribed['rest_sec'] ?? 60,
                    'tip' => $exercise->tip ?? 'Focus on proper form'
                ]);
            } else {
                // More sets to go
                $remainingSets = $prescribed['sets'] - $step->sets_completed;
                
                if ($score >= 8) {
                    $message = MessageTemplates::get('adapt_hard', $user->locale, [
                        'score' => $score,
                        'sets' => $remainingSets,
                        'reps' => $prescribed['reps'],
                        'rest' => $prescribed['rest_sec']
                    ]);
                } elseif ($score <= 4) {
                    $message = MessageTemplates::get('adapt_easy', $user->locale, [
                        'score' => $score,
                        'sets' => $remainingSets,
                        'reps' => $prescribed['reps'],
                        'rest' => $prescribed['rest_sec']
                    ]);
                } else {
                    $message = "Perfect difficulty! {$remainingSets} more sets to go. Rest {$prescribed['rest_sec']} seconds.";
                }
                
                $state->state = 'ask_feedback';
                $state->state_changed_at = now();
                
                return $message;
            }
            
        } catch (\Exception $e) {
            Log::error('Error adapting exercise: ' . $e->getMessage());
            return "Error processing feedback. Please try again.";
        }
    }
    
    /**
     * Move to next exercise
     */
    protected function moveToNextExercise($user, $state)
    {
        try {
            // Get current session progress
            $progress = $this->sessionEngine->getSessionProgress($user->id);
            
            if (!$progress) {
                return "No active session found. Type menu for options.";
            }
            
            // Check if session is complete
            if ($progress['progress_percentage'] >= 100) {
                $this->sessionEngine->endSession($user->id);
                $state->state = 'end_session';
                $totalSeconds = $progress['session']->total_duration ?? ($progress['session']->total_minutes * 60);
                $state->context = array_merge($state->context ?? [], [
                    'total_minutes' => round($totalSeconds / 60)
                ]);
                $state->state_changed_at = now();
                
                return MessageTemplates::get('end_session', $user->locale, [
                    'minutes' => $state->context['total_minutes'],
                    'trainer_name' => $user->username
                ]);
            }
            
            // Move to next exercise
            $next = $this->sessionEngine->startNextExercise($user->id);
            
            if (!$next) {
                return "Error moving to next exercise. Please try again.";
            }
            
            $exercise = $next['exercise'];
            $prescribed = json_decode($next['step']->prescribed, true);
            
            $state->state = 'ask_feedback';
            $state->context = array_merge($state->context ?? [], [
                'current_step_id' => $next['step']->id,
                'exercise_name' => $exercise->name
            ]);
            $state->state_changed_at = now();
            
            return MessageTemplates::get('exercise_card', $user->locale, [
                'exercise_name' => $exercise->name ?? 'Exercise',
                'sets' => $prescribed['sets'] ?? 3,
                'reps' => $prescribed['reps'] ?? 10,
                'rest' => $prescribed['rest_sec'] ?? 60,
                'tip' => $exercise->tip ?? 'Focus on proper form'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error moving to next exercise: ' . $e->getMessage());
            return "Error moving to next exercise. Please try again.";
        }
    }
    
    /**
     * Show user profile
     */
    protected function showUserProfile($user)
    {
        $profile = "Your Profile:\n";
        $profile .= "Name: " . ($user->name ?? 'Not set') . "\n";
        $profile .= "Username: " . ($user->username ?? 'Not set') . "\n";
        $profile .= "Goal: " . ($user->goal ?? 'Not set') . "\n";
        $profile .= "Height: " . ($user->height_cm ?? 'Not set') . " cm\n";
        $profile .= "Weight: " . ($user->weight_kg ?? 'Not set') . " kg\n";
        $profile .= "Activity: " . ($user->activity_score ?? 'Not set') . "/10\n\n";
        $profile .= "Type menu for options.";
        
        return $profile;
    }
    
    /**
     * Check if user profile is complete
     */
    protected function isProfileComplete($user)
    {
        return $user->username && $user->goal && $user->sex && 
               $user->dob && $user->height_cm && $user->weight_kg && 
               $user->activity_score;
    }
    
    /**
     * Handle information collection
     */
    protected function handleInfoCollection($user, $state, $message, $context)
    {
        $step = $context['step'] ?? 'name';
        
        switch ($step) {
            case 'name':
                $user->name = $message;
                $user->save();
                
                $state->context = ['step' => 'goal', 'name' => $message];
                
                return "Great! Nice to meet you, *{$message}*! 😊\n\n" .
                       "Now, what's your main fitness goal?\n\n" .
                       "Choose one:\n" .
                       "1️⃣ *Strength* - Build muscle and power\n" .
                       "2️⃣ *Mobility* - Improve flexibility and range of motion\n" .
                       "3️⃣ *Fat Loss* - Burn calories and lose weight\n" .
                       "4️⃣ *Rehab* - Recover from injury or surgery\n\n" .
                       "Reply with the number or type your goal!";
                
            case 'goal':
                $goal = $this->parseGoal($message);
                $user->goal = $goal;
                $user->save();
                
                $state->context = ['step' => 'level', 'name' => $context['name'], 'goal' => $goal];
                
                return "Perfect! *{$goal}* training it is! 💪\n\n" .
                       "What's your current fitness level?\n\n" .
                       "1️⃣ *Beginner* - New to exercise or returning after a long break\n" .
                       "2️⃣ *Intermediate* - Exercise regularly, know the basics\n" .
                       "3️⃣ *Advanced* - Experienced, looking for challenging workouts\n\n" .
                       "Reply with the number or describe your level!";
                
            case 'level':
                $level = $this->parseLevel($message);
                
                // Create user profile
                $user->activity_score = $this->getActivityScore($level);
                $user->save();
                
                // Move to goal selection
                $state->state = 'selecting_goal';
                $state->context = ['name' => $context['name'], 'goal' => $context['goal'], 'level' => $level];
                
                return "Excellent! You're at *{$level}* level! 🎯\n\n" .
                       "Now let's create your personalized workout plan!\n\n" .
                       "I'll analyze your goals and create the perfect routine.\n" .
                       "This will take just a moment... ⏳";
                
            default:
                return $this->handleStartState($user, $state, $message);
        }
    }
    
    /**
     * Helper methods
     */
    protected function parseGoal($message)
    {
        $message = strtolower($message);
        
        if (strpos($message, 'strength') !== false || strpos($message, '1') !== false) {
            return 'strength';
        } elseif (strpos($message, 'mobility') !== false || strpos($message, '2') !== false) {
            return 'mobility';
        } elseif (strpos($message, 'fat loss') !== false || strpos($message, 'weight') !== false || strpos($message, '3') !== false) {
            return 'fat_loss';
        } elseif (strpos($message, 'fat loss') !== false || strpos($message, '4') !== false) {
            return 'rehab';
        }
        
        return 'strength'; // default
    }
    
    protected function parseLevel($message)
    {
        $message = strtolower($message);
        
        if (strpos($message, 'beginner') !== false || strpos($message, '1') !== false || strpos($message, 'new') !== false) {
            return 'beginner';
        } elseif (strpos($message, 'intermediate') !== false || strpos($message, '2') !== false || strpos($message, 'regular') !== false) {
            return 'intermediate';
        } elseif (strpos($message, 'advanced') !== false || strpos($message, '3') !== false || strpos($message, 'experienced') !== false) {
            return 'advanced';
        }
        
        return 'beginner'; // default
    }
    
    protected function getActivityScore($level)
    {
        switch ($level) {
            case 'beginner': return 3;
            case 'intermediate': return 6;
            case 'advanced': return 9;
            default: return 5;
        }
    }
    
    protected function handleGoalSelection($user, $state, $message, $context)
    {
        // For now, just move to welcome state
        $state->state = 'welcome';
        $state->context = [];
        
        return "🎯 Goal selection coming soon! Stay tuned!";
    }
    
    protected function handleWorkoutSession($user, $state, $message, $messageType, $mediaUrl, $context)
    {
        // For now, just return a message
        return "🏋️‍♂️ Workout session coming soon! Stay tuned!";
    }
    
    protected function handleFeedbackCollection($user, $state, $message, $context)
    {
        // For now, just return a message
        return "💬 Feedback collection coming soon! Stay tuned!";
    }
    
    protected function handleUnknownState($user, $state, $message)
    {
        // Reset to welcome state
        $state->state = 'welcome';
        $state->context = [];
        
        return $this->handleStartState($user, $state, $message);
    }
    
    protected function getErrorMessage()
    {
        return "😔 *Oops! Something went wrong.*\n\n" .
               "Please try again or contact support if the problem persists.\n\n" .
               "Type *HELP* for assistance.";
    }

    /**
     * Send message using the appropriate WhatsApp service
     */
    public function sendMessage(string $phoneNumber, string $message, array $options = [])
    {
        // Check if Baileys is enabled and available
        if (config('services.baileys.enabled', false) && $this->baileysService->isAvailable()) {
            return $this->baileysService->sendMessage($phoneNumber, $message, $options);
        }
        
        // Fallback to WhatsApp Business API
        return $this->whatsappApiService->sendMessage($phoneNumber, $message, $options);
    }

    /**
     * Send media using the appropriate WhatsApp service
     */
    public function sendMedia(string $phoneNumber, string $mediaUrl, string $caption = '', string $type = 'image')
    {
        // Check if Baileys is enabled and available
        if (config('services.baileys.enabled', false) && $this->baileysService->isAvailable()) {
            return $this->baileysService->sendMedia($phoneNumber, $mediaUrl, $caption, $type);
        }
        
        // Fallback to WhatsApp Business API
        return $this->whatsappApiService->sendMedia($phoneNumber, $mediaUrl, $type, ['caption' => $caption]);
    }
    
    protected function updateConversationState($user, $state)
    {
        $state->save();
    }
    
    /**
     * Detect exercise mention in user message
     */
    protected function detectExerciseMention(string $message): ?string
    {
        $message = strtolower($message);
        
        // Common exercise keywords
        $exerciseKeywords = [
            'push up', 'pushup', 'push-ups',
            'squat', 'squats',
            'plank', 'planks',
            'burpee', 'burpees',
            'lunge', 'lunges',
            'sit up', 'situp', 'sit-ups',
            'pull up', 'pullup', 'pull-ups',
            'dip', 'dips',
            'mountain climber', 'mountain climbers',
            'jumping jack', 'jumping jacks',
            'crunch', 'crunches',
            'deadlift', 'deadlifts',
            'bench press', 'benchpress',
            'overhead press', 'overheadpress',
            'bicep curl', 'bicep curls',
            'tricep extension', 'tricep extensions',
            'shoulder press', 'shoulderpress',
            'chest press', 'chestpress',
            'leg press', 'legpress',
            'calf raise', 'calf raises',
            'glute bridge', 'glute bridges',
            'wall sit', 'wall sits',
            'high knee', 'high knees',
            'butt kick', 'butt kicks',
            'jumping squat', 'jumping squats',
            'pike push up', 'pike pushup',
            'diamond push up', 'diamond pushup',
            'wide push up', 'wide pushup',
            'incline push up', 'incline pushup',
            'decline push up', 'decline pushup'
        ];
        
        foreach ($exerciseKeywords as $exercise) {
            if (strpos($message, $exercise) !== false) {
                return $exercise;
            }
        }
        
        return null;
    }
    
    /**
     * Get user's latest selfie path
     */
    protected function getUserSelfiePath(User $user): ?string
    {
        $selfie = $user->selfieAssets()
            ->whereNotNull('processed_url')
            ->orderBy('created_at', 'desc')
            ->first();
            
        if ($selfie && $selfie->processed_url) {
            return $selfie->processed_url;
        }
        
        return null;
    }
    
    /**
     * Get session help message based on locale
     */
    protected function getSessionHelpMessage(string $locale = 'en'): string
    {
        $messages = [
            'en' => "💪 *Workout Session Help*\n\n" .
                   "• Type an exercise name to get illustrated instructions\n" .
                   "• Send 'help' for more options\n" .
                   "• Send 'stop' to end your session\n\n" .
                   "What exercise would you like to do?",
            'es' => "💪 *Ayuda de Sesión de Entrenamiento*\n\n" .
                   "• Escribe el nombre de un ejercicio para obtener instrucciones ilustradas\n" .
                   "• Envía 'ayuda' para más opciones\n" .
                   "• Envía 'parar' para terminar tu sesión\n\n" .
                   "¿Qué ejercicio te gustaría hacer?",
            'fr' => "💪 *Aide de Session d'Entraînement*\n\n" .
                   "• Tapez un nom d'exercice pour obtenir des instructions illustrées\n" .
                   "• Envoyez 'aide' pour plus d'options\n" .
                   "• Envoyez 'arrêter' pour terminer votre session\n\n" .
                   "Quel exercice aimeriez-vous faire?"
        ];
        
        return $messages[$locale] ?? $messages['en'];
    }
} 
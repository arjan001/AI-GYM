<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Services\WhatsAppBusinessApiService;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    protected $whatsAppService;

    public function __construct(WhatsAppBusinessApiService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    /**
     * Send a notification to a user
     */
    public function sendNotification(User $user, string $type, string $title, string $message, array $data = [], string $channel = 'whatsapp')
    {
        try {
            // Create notification record
            $notification = Notification::create([
                'user_id' => $user->id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => $data,
                'channel' => $channel,
                'delivery_status' => Notification::STATUS_PENDING
            ]);

            // Send based on channel
            switch ($channel) {
                case Notification::CHANNEL_WHATSAPP:
                    return $this->sendViaWhatsApp($notification, $user);
                case Notification::CHANNEL_EMAIL:
                    return $this->sendViaEmail($notification, $user);
                case Notification::CHANNEL_IN_APP:
                    return $this->sendInApp($notification, $user);
                default:
                    throw new \Exception("Unsupported notification channel: {$channel}");
            }
        } catch (\Exception $e) {
            Log::error('Failed to send notification', [
                'user_id' => $user->id,
                'type' => $type,
                'channel' => $channel,
                'error' => $e->getMessage()
            ]);
            
            if (isset($notification)) {
                $notification->markAsFailed();
            }
            
            return false;
        }
    }

    /**
     * Send notification via WhatsApp
     */
    protected function sendViaWhatsApp(Notification $notification, User $user)
    {
        try {
            $response = $this->whatsAppService->sendMessage(
                $user->phone,
                $notification->message
            );

            if ($response['success']) {
                $notification->markAsSent();
                return true;
            } else {
                $notification->markAsFailed();
                return false;
            }
        } catch (\Exception $e) {
            $notification->markAsFailed();
            throw $e;
        }
    }

    /**
     * Send notification via email
     */
    protected function sendViaEmail(Notification $notification, User $user)
    {
        // TODO: Implement email sending logic
        // For now, just mark as sent
        $notification->markAsSent();
        return true;
    }

    /**
     * Send in-app notification
     */
    protected function sendInApp(Notification $notification, User $user)
    {
        // In-app notifications are stored in database and retrieved via API
        $notification->markAsSent();
        return true;
    }

    /**
     * Send session reminder
     */
    public function sendSessionReminder(User $user, $sessionData = [])
    {
        $title = $user->locale === 'nl' ? 'Workout Herinnering' : 'Workout Reminder';
        $message = $user->locale === 'nl' 
            ? "Hallo {$user->name}! Tijd voor je workout! 🏋️‍♂️\n\nKlaar om te beginnen? Stuur 'start' om je sessie te beginnen."
            : "Hello {$user->name}! Time for your workout! 🏋️‍♂️\n\nReady to start? Send 'start' to begin your session.";

        return $this->sendNotification(
            $user,
            Notification::TYPE_SESSION_REMINDER,
            $title,
            $message,
            $sessionData
        );
    }

    /**
     * Send feedback request
     */
    public function sendFeedbackRequest(User $user, $sessionData = [])
    {
        $title = $user->locale === 'nl' ? 'Feedback Verzoek' : 'Feedback Request';
        $message = $user->locale === 'nl'
            ? "Hallo {$user->name}! Hoe ging je workout? 🤔\n\nGeef ons feedback door 'feedback' te sturen."
            : "Hello {$user->name}! How was your workout? 🤔\n\nSend us feedback by typing 'feedback'.";

        return $this->sendNotification(
            $user,
            Notification::TYPE_FEEDBACK_REQUEST,
            $title,
            $message,
            $sessionData
        );
    }

    /**
     * Send welcome message
     */
    public function sendWelcomeMessage(User $user)
    {
        $title = $user->locale === 'nl' ? 'Welkom!' : 'Welcome!';
        $message = $user->locale === 'nl'
            ? "Welkom bij je persoonlijke gym coach! 🎉\n\nIk ga je helpen met je fitness doelen. Laten we beginnen!"
            : "Welcome to your personal gym coach! 🎉\n\nI'm here to help you reach your fitness goals. Let's get started!";

        return $this->sendNotification(
            $user,
            Notification::TYPE_WELCOME,
            $title,
            $message
        );
    }

    /**
     * Send achievement notification
     */
    public function sendAchievement(User $user, string $achievement, array $data = [])
    {
        $title = $user->locale === 'nl' ? 'Prestatie!' : 'Achievement!';
        $message = $user->locale === 'nl'
            ? "Gefeliciteerd {$user->name}! 🎉\n\nJe hebt een nieuwe prestatie behaald: {$achievement}"
            : "Congratulations {$user->name}! 🎉\n\nYou've achieved a new milestone: {$achievement}";

        return $this->sendNotification(
            $user,
            Notification::TYPE_ACHIEVEMENT,
            $title,
            $message,
            $data
        );
    }

    /**
     * Send exercise tip
     */
    public function sendExerciseTip(User $user, string $tip, array $data = [])
    {
        $title = $user->locale === 'nl' ? 'Fitness Tip' : 'Fitness Tip';
        $message = $user->locale === 'nl'
            ? "💡 Fitness Tip voor {$user->name}:\n\n{$tip}"
            : "💡 Fitness Tip for {$user->name}:\n\n{$tip}";

        return $this->sendNotification(
            $user,
            Notification::TYPE_EXERCISE_TIP,
            $title,
            $message,
            $data
        );
    }

    /**
     * Send motivational message
     */
    public function sendMotivation(User $user, string $message, array $data = [])
    {
        $title = $user->locale === 'nl' ? 'Motivatie' : 'Motivation';
        
        return $this->sendNotification(
            $user,
            Notification::TYPE_MOTIVATION,
            $title,
            $message,
            $data
        );
    }

    /**
     * Send system update notification
     */
    public function sendSystemUpdate(User $user, string $update, array $data = [])
    {
        $title = $user->locale === 'nl' ? 'Systeem Update' : 'System Update';
        $message = $user->locale === 'nl'
            ? "🔔 Systeem Update:\n\n{$update}"
            : "🔔 System Update:\n\n{$update}";

        return $this->sendNotification(
            $user,
            Notification::TYPE_SYSTEM_UPDATE,
            $title,
            $message,
            $data
        );
    }

    /**
     * Bulk send notifications
     */
    public function sendBulkNotifications(array $userIds, string $type, string $title, string $message, array $data = [], string $channel = 'whatsapp')
    {
        $users = User::whereIn('id', $userIds)->get();
        $results = [];

        foreach ($users as $user) {
            $results[] = [
                'user_id' => $user->id,
                'success' => $this->sendNotification($user, $type, $title, $message, $data, $channel)
            ];
        }

        return $results;
    }

    /**
     * Get user's unread notifications
     */
    public function getUnreadNotifications(User $user, int $limit = 10)
    {
        return $user->notifications()
            ->unread()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Notification $notification)
    {
        return $notification->markAsRead();
    }

    /**
     * Mark all user notifications as read
     */
    public function markAllAsRead(User $user)
    {
        return $user->notifications()
            ->unread()
            ->update(['read_at' => now()]);
    }
} 
<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendScheduledNotifications extends Command
{
    protected $signature = 'notifications:send-scheduled {--type=session-reminder}';
    protected $description = 'Send scheduled notifications to users';

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $type = $this->option('type');
        
        switch ($type) {
            case 'session-reminder':
                $this->sendSessionReminders();
                break;
            case 'feedback-request':
                $this->sendFeedbackRequests();
                break;
            case 'motivation':
                $this->sendMotivationalMessages();
                break;
            case 'exercise-tips':
                $this->sendExerciseTips();
                break;
            default:
                $this->error("Unknown notification type: {$type}");
                return 1;
        }

        $this->info("Scheduled notifications sent successfully!");
        return 0;
    }

    protected function sendSessionReminders()
    {
        $this->info('Sending session reminders...');

        // Get users who haven't had a session in the last 24 hours
        $users = User::where('is_active', true)
            ->whereDoesntHave('sessions', function ($query) {
                $query->where('created_at', '>=', now()->subDay());
            })
            ->get();

        $count = 0;
        foreach ($users as $user) {
            try {
                $this->notificationService->sendSessionReminder($user);
                $count++;
                $this->line("Sent reminder to {$user->name} ({$user->phone})");
            } catch (\Exception $e) {
                Log::error('Failed to send session reminder', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
                $this->error("Failed to send reminder to {$user->name}: {$e->getMessage()}");
            }
        }

        $this->info("Sent {$count} session reminders");
    }

    protected function sendFeedbackRequests()
    {
        $this->info('Sending feedback requests...');

        // Get users who completed a session in the last 2 hours but haven't given feedback
        $users = User::where('is_active', true)
            ->whereHas('sessions', function ($query) {
                $query->where('completed_at', '>=', now()->subHours(2))
                      ->where('completed_at', '<=', now()->subHour());
            })
            ->whereDoesntHave('feedback', function ($query) {
                $query->where('created_at', '>=', now()->subHours(2));
            })
            ->get();

        $count = 0;
        foreach ($users as $user) {
            try {
                $this->notificationService->sendFeedbackRequest($user);
                $count++;
                $this->line("Sent feedback request to {$user->name} ({$user->phone})");
            } catch (\Exception $e) {
                Log::error('Failed to send feedback request', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
                $this->error("Failed to send feedback request to {$user->name}: {$e->getMessage()}");
            }
        }

        $this->info("Sent {$count} feedback requests");
    }

    protected function sendMotivationalMessages()
    {
        $this->info('Sending motivational messages...');

        // Get users who haven't had a session in 3+ days
        $users = User::where('is_active', true)
            ->whereDoesntHave('sessions', function ($query) {
                $query->where('created_at', '>=', now()->subDays(3));
            })
            ->get();

        $motivationalMessages = [
            'en' => [
                "Hey! Don't let your fitness goals slip away! 💪 Every journey starts with a single step. Ready to get back on track?",
                "Missing your workouts? Remember why you started! 🎯 You've got this - let's make today count!",
                "Your future self will thank you for the work you do today! 🌟 Time to crush those fitness goals!",
                "No excuses, just results! 💯 Your body can do it, it's time to convince your mind. Let's go!",
                "Small progress is still progress! 🚀 Don't give up on what you want most for what you want now."
            ],
            'nl' => [
                "Hé! Laat je fitness doelen niet wegglippen! 💪 Elke reis begint met een enkele stap. Klaar om weer op het juiste pad te komen?",
                "Mis je je workouts? Denk eraan waarom je begonnen bent! 🎯 Je kunt het - laten we vandaag tellen!",
                "Je toekomstige zelf zal je bedanken voor het werk dat je vandaag doet! 🌟 Tijd om die fitness doelen te verpletteren!",
                "Geen excuses, alleen resultaten! 💯 Je lichaam kan het, het is tijd om je geest te overtuigen. Laten we gaan!",
                "Kleine vooruitgang is nog steeds vooruitgang! 🚀 Geef niet op wat je het meest wilt voor wat je nu wilt."
            ]
        ];

        $count = 0;
        foreach ($users as $user) {
            try {
                $locale = $user->locale ?? 'en';
                $messages = $motivationalMessages[$locale] ?? $motivationalMessages['en'];
                $message = $messages[array_rand($messages)];

                $this->notificationService->sendMotivation($user, $message);
                $count++;
                $this->line("Sent motivation to {$user->name} ({$user->phone})");
            } catch (\Exception $e) {
                Log::error('Failed to send motivational message', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
                $this->error("Failed to send motivation to {$user->name}: {$e->getMessage()}");
            }
        }

        $this->info("Sent {$count} motivational messages");
    }

    protected function sendExerciseTips()
    {
        $this->info('Sending exercise tips...');

        // Get active users who had a session in the last week
        $users = User::where('is_active', true)
            ->whereHas('sessions', function ($query) {
                $query->where('created_at', '>=', now()->subWeek());
            })
            ->get();

        $exerciseTips = [
            'en' => [
                "💡 Tip: Always warm up before your workout to prevent injuries and improve performance!",
                "💡 Tip: Focus on proper form over heavy weights - quality beats quantity every time!",
                "💡 Tip: Don't forget to breathe! Proper breathing helps you lift more and stay energized.",
                "💡 Tip: Rest days are just as important as workout days - your body needs time to recover!",
                "💡 Tip: Stay hydrated! Drink water before, during, and after your workout for best results."
            ],
            'nl' => [
                "💡 Tip: Warm altijd op voor je workout om blessures te voorkomen en prestaties te verbeteren!",
                "💡 Tip: Focus op de juiste vorm in plaats van zware gewichten - kwaliteit verslaat altijd kwantiteit!",
                "💡 Tip: Vergeet niet te ademen! Goede ademhaling helpt je meer te tillen en energiek te blijven.",
                "💡 Tip: Rustdagen zijn net zo belangrijk als workoutdagen - je lichaam heeft tijd nodig om te herstellen!",
                "💡 Tip: Blijf gehydrateerd! Drink water voor, tijdens en na je workout voor de beste resultaten."
            ]
        ];

        $count = 0;
        foreach ($users as $user) {
            try {
                $locale = $user->locale ?? 'en';
                $tips = $exerciseTips[$locale] ?? $exerciseTips['en'];
                $tip = $tips[array_rand($tips)];

                $this->notificationService->sendExerciseTip($user, $tip);
                $count++;
                $this->line("Sent exercise tip to {$user->name} ({$user->phone})");
            } catch (\Exception $e) {
                Log::error('Failed to send exercise tip', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
                $this->error("Failed to send exercise tip to {$user->name}: {$e->getMessage()}");
            }
        }

        $this->info("Sent {$count} exercise tips");
    }
} 
<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class TestNotifications extends Command
{
    protected $signature = 'notifications:test {--user-id=} {--type=session_reminder} {--channel=whatsapp}';
    protected $description = 'Test the notification system by sending a test notification';

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $userId = $this->option('user-id');
        $type = $this->option('type');
        $channel = $this->option('channel');

        // Get user
        if ($userId) {
            $user = User::find($userId);
            if (!$user) {
                $this->error("User with ID {$userId} not found");
                return 1;
            }
        } else {
            $user = User::first();
            if (!$user) {
                $this->error("No users found in database");
                return 1;
            }
        }

        $this->info("Testing notification system...");
        $this->info("User: {$user->name} ({$user->phone})");
        $this->info("Type: {$type}");
        $this->info("Channel: {$channel}");

        try {
            $result = $this->notificationService->sendNotification(
                $user,
                $type,
                'Test Notification',
                'This is a test notification to verify the system is working properly.',
                $channel
            );

            if ($result) {
                $this->info("✅ Test notification sent successfully!");
                $this->info("Check the notifications table for the created record");
            } else {
                $this->error("❌ Failed to send test notification");
                return 1;
            }
        } catch (\Exception $e) {
            $this->error("❌ Error sending test notification: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
} 
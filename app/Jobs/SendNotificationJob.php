<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 60;
    public $tries = 3;

    protected $notificationId;

    public function __construct($notificationId)
    {
        $this->notificationId = $notificationId;
    }

    public function handle(NotificationService $notificationService)
    {
        try {
            $notification = Notification::findOrFail($this->notificationId);
            $user = $notification->user;

            if (!$user) {
                Log::error('User not found for notification', ['notification_id' => $this->notificationId]);
                $notification->markAsFailed();
                return;
            }

            // Send based on channel
            switch ($notification->channel) {
                case Notification::CHANNEL_WHATSAPP:
                    $this->sendViaWhatsApp($notification, $user, $notificationService);
                    break;
                case Notification::CHANNEL_EMAIL:
                    $this->sendViaEmail($notification, $user, $notificationService);
                    break;
                case Notification::CHANNEL_IN_APP:
                    $this->sendInApp($notification, $user, $notificationService);
                    break;
                default:
                    throw new \Exception("Unsupported notification channel: {$notification->channel}");
            }
        } catch (\Exception $e) {
            Log::error('Failed to send notification job', [
                'notification_id' => $this->notificationId,
                'error' => $e->getMessage()
            ]);

            if (isset($notification)) {
                $notification->markAsFailed();
            }
        }
    }

    protected function sendViaWhatsApp($notification, $user, $notificationService)
    {
        // This will be handled by the NotificationService
        $notificationService->sendNotification(
            $user,
            $notification->type,
            $notification->title,
            $notification->message,
            $notification->data ?? [],
            Notification::CHANNEL_WHATSAPP
        );
    }

    protected function sendViaEmail($notification, $user, $notificationService)
    {
        // This will be handled by the NotificationService
        $notificationService->sendNotification(
            $user,
            $notification->type,
            $notification->title,
            $notification->message,
            $notification->data ?? [],
            Notification::CHANNEL_EMAIL
        );
    }

    protected function sendInApp($notification, $user, $notificationService)
    {
        // This will be handled by the NotificationService
        $notificationService->sendNotification(
            $user,
            $notification->type,
            $notification->title,
            $notification->message,
            $notification->data ?? [],
            Notification::CHANNEL_IN_APP
        );
    }

    public function failed(\Throwable $exception)
    {
        Log::error('SendNotificationJob failed', [
            'notification_id' => $this->notificationId,
            'error' => $exception->getMessage()
        ]);

        $notification = Notification::find($this->notificationId);
        if ($notification) {
            $notification->markAsFailed();
        }
    }
} 
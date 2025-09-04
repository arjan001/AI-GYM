<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\NotificationService;
use App\Services\WhatsAppBusinessApiService;
use App\Models\User;
use App\Models\Notification;
use Mockery;

class NotificationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_send_notification_creates_record_and_marks_sent_on_success()
    {
        $user = User::factory()->create(['phone' => '31600000000']);

        $mockApi = Mockery::mock(WhatsAppBusinessApiService::class);
        $mockApi->shouldReceive('sendMessage')
            ->once()
            ->andReturn(['success' => true, 'message_id' => 'wamid.test']);

        $service = new NotificationService($mockApi);

        $result = $service->sendNotification($user, 'motivation', 'Title', 'Message', [], 'whatsapp');

        $this->assertTrue($result);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $user->id,
            'type' => 'motivation',
            'title' => 'Title',
            'channel' => 'whatsapp',
            'delivery_status' => Notification::STATUS_SENT,
        ]);
    }
}
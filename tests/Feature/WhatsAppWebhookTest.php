<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_webhook_accepts_valid_payload()
    {
        $payload = [
            'entry' => [[
                'changes' => [[
                    'value' => [
                        'messages' => [[
                            'from' => '31600000000',
                            'id' => 'wamid.test',
                            'timestamp' => now()->timestamp,
                            'type' => 'text',
                            'text' => ['body' => 'Hi']
                        ]]
                    ]
                ]]
            ]]
        ];

        $response = $this->postJson('/whatsapp/incoming', $payload);

        $response->assertStatus(200)->assertJson(['status' => 'ok']);
    }
}
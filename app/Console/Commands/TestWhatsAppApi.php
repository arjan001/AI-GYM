<?php

namespace App\Console\Commands;

use App\Services\WhatsAppBusinessApiService;
use Illuminate\Console\Command;

class TestWhatsAppApi extends Command
{
    protected $signature = 'whatsapp:test-api {--phone=} {--message=}';
    protected $description = 'Test WhatsApp Business API integration';

    protected $whatsappApi;

    public function __construct(WhatsAppBusinessApiService $whatsappApi)
    {
        parent::__construct();
        $this->whatsappApi = $whatsappApi;
    }

    public function handle()
    {
        $this->info('Testing WhatsApp Business API Integration...');
        
        // Test 1: Configuration Status
        $this->info("\n1. Checking Configuration Status:");
        $config = $this->whatsappApi->getConfigStatus();
        
        foreach ($config as $key => $value) {
            $status = $value === 'Configured' || $value === 'Ready' ? '✅' : '❌';
            $this->line("   {$key}: {$status} {$value}");
        }
        
        // Test 2: API Connection
        $this->info("\n2. Testing API Connection:");
        $connection = $this->whatsappApi->testConnection();
        
        if ($connection['success']) {
            $this->info("   ✅ {$connection['message']}");
            if (isset($connection['phone_number'])) {
                $this->line("   Phone Number: {$connection['phone_number']}");
            }
        } else {
            $this->error("   ❌ {$connection['error']}");
        }
        
        // Test 3: Send Test Message (if phone and message provided)
        $phone = $this->option('phone');
        $message = $this->option('message');
        
        if ($phone && $message) {
            $this->info("\n3. Testing Message Sending:");
            $this->line("   Phone: {$phone}");
            $this->line("   Message: {$message}");
            
            $result = $this->whatsappApi->sendMessage($phone, $message);
            
            if ($result['success']) {
                $this->info("   ✅ Message sent successfully!");
                $this->line("   Message ID: {$result['message_id']}");
            } else {
                $this->error("   ❌ Failed to send message: {$result['error']}");
                if (isset($result['code'])) {
                    $this->line("   Error Code: {$result['code']}");
                }
            }
        } else {
            $this->info("\n3. Message Test (Skipped - use --phone and --message options)");
            $this->line("   Example: php artisan whatsapp:test-api --phone=+1234567890 --message='Hello World'");
        }
        
        // Test 4: Rate Limiting
        $this->info("\n4. Testing Rate Limiting:");
        $testPhone = '1234567890';
        $this->line("   Testing rate limiting for phone: {$testPhone}");
        
        // Check current rate limit
        $key = "whatsapp_rate_limit:{$testPhone}";
        $current = \Illuminate\Support\Facades\Cache::get($key, 0);
        $this->line("   Current rate limit count: {$current}");
        
        // Test 5: Phone Number Formatting
        $this->info("\n5. Testing Phone Number Formatting:");
        $testNumbers = ['+31612345678', '0612345678', '31612345678'];
        
        foreach ($testNumbers as $testNumber) {
            $reflection = new \ReflectionClass($this->whatsappApi);
            $method = $reflection->getMethod('formatPhoneNumber');
            $method->setAccessible(true);
            $formatted = $method->invoke($this->whatsappApi, $testNumber);
            $this->line("   {$testNumber} → {$formatted}");
        }
        
        $this->info("\nWhatsApp API Test Complete!");
        
        if (!$connection['success']) {
            $this->warn("\n⚠️  API connection failed. Please check your configuration:");
            $this->line("   - WHATSAPP_ACCESS_TOKEN");
            $this->line("   - WHATSAPP_PHONE_NUMBER_ID");
            $this->line("   - WHATSAPP_API_URL");
        }
        
        return 0;
    }
} 
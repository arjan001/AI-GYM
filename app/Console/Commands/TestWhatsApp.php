<?php

namespace App\Console\Commands;

use App\Services\WhatsAppService;
use Illuminate\Console\Command;

class TestWhatsApp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'whatsapp:test {phone} {message}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test WhatsApp service functionality';

    protected $whatsappService;

    /**
     * Create a new command instance.
     */
    public function __construct(WhatsAppService $whatsappService)
    {
        parent::__construct();
        $this->whatsappService = $whatsappService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $message = $this->argument('message');

        $this->info("Testing WhatsApp service...");
        $this->info("Phone: {$phone}");
        $this->info("Message: {$message}");
        $this->line('');

        try {
            $response = $this->whatsappService->processMessage($phone, $message);
            
            $this->info("✅ Response generated successfully!");
            $this->line('');
            $this->line("Response:");
            $this->line($response);
            
        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
            $this->line('');
            $this->line("Stack trace:");
            $this->line($e->getTraceAsString());
        }
    }
} 
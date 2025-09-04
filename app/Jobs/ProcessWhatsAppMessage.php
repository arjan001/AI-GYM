<?php

namespace App\Jobs;

use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessWhatsAppMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 60;
    public $tries = 3;
    
    protected $phone;
    protected $message;
    protected $messageType;
    protected $mediaUrl;
    protected $messageId;
    
    /**
     * Create a new job instance.
     */
    public function __construct($phone, $message, $messageType = 'text', $mediaUrl = null, $messageId = null)
    {
        $this->phone = $phone;
        $this->message = $message;
        $this->messageType = $messageType;
        $this->mediaUrl = $mediaUrl;
        $this->messageId = $messageId;
    }
    
    /**
     * Execute the job.
     */
    public function handle(WhatsAppService $whatsappService)
    {
        try {
            Log::info('Processing WhatsApp message job', [
                'phone' => $this->phone,
                'message' => $this->message,
                'type' => $this->messageType,
                'message_id' => $this->messageId
            ]);
            
            // Process the message
            $response = $whatsappService->processMessage(
                $this->phone,
                $this->message,
                $this->messageType,
                $this->mediaUrl
            );
            
            // Send response back to WhatsApp
            $this->sendResponse($this->phone, $response);
            
            Log::info('WhatsApp message processed successfully', [
                'phone' => $this->phone,
                'message_id' => $this->messageId,
                'response_length' => strlen($response)
            ]);
            
        } catch (\Exception $e) {
            Log::error('WhatsApp message job failed: ' . $e->getMessage(), [
                'phone' => $this->phone,
                'message_id' => $this->messageId,
                'error' => $e->getTraceAsString()
            ]);
            
            // Re-throw to trigger retry
            throw $e;
        }
    }
    
    /**
     * Send response back to WhatsApp
     */
    protected function sendResponse($phone, $message)
    {
        try {
            // In production, implement WhatsApp Business API call
            // For now, just log the response
            Log::info('WhatsApp response ready to send', [
                'phone' => $phone,
                'message' => $message
            ]);
            
            // TODO: Implement actual WhatsApp API call
            // $this->whatsappApi->sendMessage($phone, $message);
            
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp response: ' . $e->getMessage(), [
                'phone' => $phone,
                'message' => $message
            ]);
        }
    }
    
    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception)
    {
        Log::error('WhatsApp message job failed permanently', [
            'phone' => $this->phone,
            'message_id' => $this->messageId,
            'error' => $exception->getMessage()
        ]);
        
        // Could implement fallback notification here
        // e.g., send email to admin, log to external service, etc.
    }
} 
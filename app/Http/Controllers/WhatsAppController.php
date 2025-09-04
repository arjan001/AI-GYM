<?php

namespace App\Http\Controllers;

use App\Services\WhatsAppService;
use App\Services\WhatsAppBusinessApiService;
use App\Jobs\ProcessWhatsAppMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppController extends Controller
{
    protected $whatsappService;
    protected $whatsappApi;
    
    public function __construct(WhatsAppService $whatsappService, WhatsAppBusinessApiService $whatsappApi)
    {
        $this->whatsappService = $whatsappService;
        $this->whatsappApi = $whatsappApi;
    }
    
    /**
     * Handle incoming WhatsApp webhook
     */
    public function incoming(Request $request)
    {
        try {
            Log::info('WhatsApp webhook received', $request->all());
            
            // Verify webhook signature for security
            if (!$this->verifyWebhook($request)) {
                Log::warning('WhatsApp webhook signature verification failed');
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            // Extract message data
            $messageData = $this->extractMessageData($request);
            
            if (!$messageData) {
                Log::info('No valid message data found in webhook');
                return response()->json(['status' => 'ok']);
            }
            
            // Process the message directly (temporarily disable queue for testing)
            $response = $this->whatsappService->processMessage(
                $messageData['phone'],
                $messageData['message'],
                $messageData['type'],
                $messageData['media_url'] ?? null
            );
            
            // Send response back to WhatsApp
            $this->sendWhatsAppResponse($messageData['phone'], $response);
            
            return response()->json(['status' => 'ok']);
            
        } catch (\Exception $e) {
            Log::error('WhatsApp webhook error: ' . $e->getMessage(), [
                'error' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }
    
    /**
     * Handle webhook verification from WhatsApp
     */
    public function handleWebhookVerification(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');
        
        $expectedToken = config('services.whatsapp.verify_token');
        
        if ($mode === 'subscribe' && $token === $expectedToken) {
            Log::info('WhatsApp webhook verified successfully');
            return response($challenge, 200);
        }
        
        Log::warning('WhatsApp webhook verification failed', [
            'mode' => $mode,
            'token' => $token,
            'expected_token' => $expectedToken
        ]);
        
        return response('Forbidden', 403);
    }
    
    /**
     * Verify webhook signature for security
     */
    protected function verifyWebhook(Request $request)
    {
        $signature = $request->header('X-Hub-Signature-256');
        $body = $request->getContent();
        $appSecret = config('services.whatsapp.app_secret');
        
        if (!$signature || !$appSecret) {
            Log::warning('Missing webhook signature or app secret');
            return false;
        }
        
        return $this->whatsappApi->verifyWebhook($signature, $body, $appSecret);
    }
    
    /**
     * Extract message data from webhook
     */
    protected function extractMessageData(Request $request)
    {
        $data = $request->all();
        
        // Handle different webhook formats
        if (isset($data['entry'][0]['changes'][0]['value']['messages'][0])) {
            $message = $data['entry'][0]['changes'][0]['value']['messages'][0];
            
            return [
                'phone' => $message['from'],
                'message' => $message['text']['body'] ?? '',
                'type' => $message['type'] ?? 'text',
                'media_url' => $this->extractMediaUrl($message),
                'message_id' => $message['id'],
                'timestamp' => $message['timestamp']
            ];
        }
        
        // Handle test webhook
        if (isset($data['hub_mode']) && $data['hub_mode'] === 'subscribe') {
            Log::info('WhatsApp webhook verification request', $data);
            return null;
        }
        
        return null;
    }
    
    /**
     * Extract media URL from message
     */
    protected function extractMediaUrl($message)
    {
        if ($message['type'] === 'image' && isset($message['image']['id'])) {
            // In production, you would download the media from WhatsApp
            return 'https://example.com/media/' . $message['image']['id'];
        }
        
        if ($message['type'] === 'video' && isset($message['video']['id'])) {
            return 'https://example.com/media/' . $message['video']['id'];
        }
        
        return null;
    }
    
    /**
     * Send response back to WhatsApp
     */
    protected function sendWhatsAppResponse($phone, $message)
    {
        try {
            // Use the WhatsApp Business API service
            $result = $this->whatsappApi->sendMessage($phone, $message);
            
            if ($result['success']) {
                Log::info('WhatsApp response sent successfully', [
                    'phone' => $phone,
                    'message_id' => $result['message_id']
                ]);
            } else {
                Log::error('Failed to send WhatsApp response', [
                    'phone' => $phone,
                    'error' => $result['error']
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp response: ' . $e->getMessage(), [
                'phone' => $phone,
                'message' => $message
            ]);
        }
    }
    
    /**
     * Test endpoint for development
     */
    public function test(Request $request)
    {
        $phone = $request->input('phone', '+1234567890');
        $message = $request->input('message', 'Hello');
        
        $response = $this->whatsappService->processMessage($phone, $message);
        
        return response()->json([
            'phone' => $phone,
            'message' => $message,
            'response' => $response
        ]);
    }
    
    /**
     * Test WhatsApp API connection
     */
    public function testApi()
    {
        try {
            $status = $this->whatsappApi->testConnection();
            $config = $this->whatsappApi->getConfigStatus();
            
            return response()->json([
                'connection_test' => $status,
                'configuration' => $config
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

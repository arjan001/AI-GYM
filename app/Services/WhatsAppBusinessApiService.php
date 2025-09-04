<?php

namespace App\Services;

use App\Models\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class WhatsAppBusinessApiService
{
    protected $apiUrl;
    protected $accessToken;
    protected $phoneNumberId;
    protected $version;

    public function __construct()
    {
        $this->apiUrl = config('services.whatsapp.api_url', 'https://graph.facebook.com');
        $this->accessToken = config('services.whatsapp.access_token');
        $this->phoneNumberId = config('services.whatsapp.phone_number_id');
        $this->version = config('services.whatsapp.version', 'v18.0');
    }

    /**
     * Send a text message via WhatsApp
     */
    public function sendMessage(string $phoneNumber, string $message, array $options = [])
    {
        try {
            // Format phone number (remove + and add country code if needed)
            $formattedPhone = $this->formatPhoneNumber($phoneNumber);
            
            // Check rate limiting
            if ($this->isRateLimited($formattedPhone)) {
                throw new \Exception('Rate limit exceeded for this phone number');
            }

            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $formattedPhone,
                'type' => 'text',
                'text' => [
                    'body' => $message
                ]
            ];

            // Add reply-to if provided
            if (!empty($options['reply_to'])) {
                $payload['context'] = [
                    'message_id' => $options['reply_to']
                ];
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json'
            ])->post("{$this->apiUrl}/{$this->version}/{$this->phoneNumberId}/messages", $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                // Log successful message
                Log::info('WhatsApp message sent successfully', [
                    'phone' => $formattedPhone,
                    'message_id' => $data['messages'][0]['id'] ?? null,
                    'response' => $data
                ]);

                // Update rate limiting
                $this->updateRateLimit($formattedPhone);

                return [
                    'success' => true,
                    'message_id' => $data['messages'][0]['id'] ?? null,
                    'response' => $data
                ];
            } else {
                $error = $response->json();
                Log::error('WhatsApp API error', [
                    'phone' => $formattedPhone,
                    'status' => $response->status(),
                    'error' => $error
                ]);

                return [
                    'success' => false,
                    'error' => $error['error']['message'] ?? 'Unknown error',
                    'code' => $error['error']['code'] ?? $response->status()
                ];
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp service error', [
                'phone' => $phoneNumber,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'code' => 'SERVICE_ERROR'
            ];
        }
    }

    /**
     * Send a media message (image, video, document)
     */
    public function sendMedia(string $phoneNumber, string $mediaUrl, string $type, array $options = [])
    {
        try {
            $formattedPhone = $this->formatPhoneNumber($phoneNumber);
            
            if ($this->isRateLimited($formattedPhone)) {
                throw new \Exception('Rate limit exceeded for this phone number');
            }

            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $formattedPhone,
                'type' => $type,
                $type => [
                    'link' => $mediaUrl
                ]
            ];

            // Add caption for images and videos
            if (in_array($type, ['image', 'video']) && !empty($options['caption'])) {
                $payload[$type]['caption'] = $options['caption'];
            }

            // Add filename for documents
            if ($type === 'document' && !empty($options['filename'])) {
                $payload[$type]['filename'] = $options['filename'];
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json'
            ])->post("{$this->apiUrl}/{$this->version}/{$this->phoneNumberId}/messages", $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('WhatsApp media message sent successfully', [
                    'phone' => $formattedPhone,
                    'type' => $type,
                    'message_id' => $data['messages'][0]['id'] ?? null
                ]);

                $this->updateRateLimit($formattedPhone);

                return [
                    'success' => true,
                    'message_id' => $data['messages'][0]['id'] ?? null,
                    'response' => $data
                ];
            } else {
                $error = $response->json();
                Log::error('WhatsApp media API error', [
                    'phone' => $formattedPhone,
                    'type' => $type,
                    'status' => $response->status(),
                    'error' => $error
                ]);

                return [
                    'success' => false,
                    'error' => $error['error']['message'] ?? 'Unknown error',
                    'code' => $error['error']['code'] ?? $response->status()
                ];
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp media service error', [
                'phone' => $phoneNumber,
                'type' => $type,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'code' => 'SERVICE_ERROR'
            ];
        }
    }

    /**
     * Send a template message
     */
    public function sendTemplate(string $phoneNumber, string $templateName, array $components = [])
    {
        try {
            $formattedPhone = $this->formatPhoneNumber($phoneNumber);
            
            if ($this->isRateLimited($formattedPhone)) {
                throw new \Exception('Rate limit exceeded for this phone number');
            }

            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $formattedPhone,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => [
                        'code' => 'en'
                    ]
                ]
            ];

            // Add template components if provided
            if (!empty($components)) {
                $payload['template']['components'] = $components;
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json'
            ])->post("{$this->apiUrl}/{$this->version}/{$this->phoneNumberId}/messages", $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('WhatsApp template message sent successfully', [
                    'phone' => $formattedPhone,
                    'template' => $templateName,
                    'message_id' => $data['messages'][0]['id'] ?? null
                ]);

                $this->updateRateLimit($formattedPhone);

                return [
                    'success' => true,
                    'message_id' => $data['messages'][0]['id'] ?? null,
                    'response' => $data
                ];
            } else {
                $error = $response->json();
                Log::error('WhatsApp template API error', [
                    'phone' => $formattedPhone,
                    'template' => $templateName,
                    'status' => $response->status(),
                    'error' => $error
                ]);

                return [
                    'success' => false,
                    'error' => $error['error']['message'] ?? 'Unknown error',
                    'code' => $error['error']['code'] ?? $response->status()
                ];
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp template service error', [
                'phone' => $phoneNumber,
                'template' => $templateName,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'code' => 'SERVICE_ERROR'
            ];
        }
    }

    /**
     * Verify webhook signature
     */
    public function verifyWebhook(string $signature, string $body, string $appSecret)
    {
        try {
            $expectedSignature = 'sha256=' . hash_hmac('sha256', $body, $appSecret);
            return hash_equals($expectedSignature, $signature);
        } catch (\Exception $e) {
            Log::error('Webhook verification error', [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Get message delivery status
     */
    public function getMessageStatus(string $messageId)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken
            ])->get("{$this->apiUrl}/{$this->version}/{$messageId}");

            if ($response->successful()) {
                return $response->json();
            } else {
                Log::error('Failed to get message status', [
                    'message_id' => $messageId,
                    'status' => $response->status()
                ]);
                return null;
            }
        } catch (\Exception $e) {
            Log::error('Error getting message status', [
                'message_id' => $messageId,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Test API connection
     */
    public function testConnection()
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken
            ])->get("{$this->apiUrl}/{$this->version}/{$this->phoneNumberId}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => 'WhatsApp API connection successful',
                    'phone_number' => $response->json()['phone_numbers'][0]['display_phone_number'] ?? 'Unknown'
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'API connection failed',
                    'status' => $response->status()
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Connection error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Format phone number for WhatsApp API
     */
    protected function formatPhoneNumber(string $phoneNumber): string
    {
        // Remove all non-digit characters
        $cleaned = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Remove leading zeros
        $cleaned = ltrim($cleaned, '0');
        
        // Ensure it starts with country code (assume +31 for Netherlands if not provided)
        if (strlen($cleaned) === 9) {
            $cleaned = '31' . $cleaned;
        }
        
        return $cleaned;
    }

    /**
     * Check rate limiting for a phone number
     */
    protected function isRateLimited(string $phoneNumber): bool
    {
        $key = "whatsapp_rate_limit:{$phoneNumber}";
        $limit = Cache::get($key, 0);
        
        // Allow max 5 messages per minute per phone number
        return $limit >= 5;
    }

    /**
     * Update rate limiting counter
     */
    protected function updateRateLimit(string $phoneNumber): void
    {
        $key = "whatsapp_rate_limit:{$phoneNumber}";
        $current = Cache::get($key, 0);
        
        Cache::put($key, $current + 1, now()->addMinute());
    }

    /**
     * Get API configuration status
     */
    public function getConfigStatus(): array
    {
        return [
            'api_url' => $this->apiUrl,
            'version' => $this->version,
            'phone_number_id' => $this->phoneNumberId ? 'Configured' : 'Not configured',
            'access_token' => $this->accessToken ? 'Configured' : 'Not configured',
            'status' => ($this->accessToken && $this->phoneNumberId) ? 'Ready' : 'Not ready'
        ];
    }
} 
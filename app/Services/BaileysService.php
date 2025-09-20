<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BaileysService
{
    protected $serviceUrl;
    protected $apiKey;
    protected $sessionName;

    public function __construct()
    {
        $this->serviceUrl = config('services.baileys.service_url', 'http://localhost:3000');
        $this->apiKey = config('services.baileys.api_key');
        $this->sessionName = config('services.baileys.session_name', 'gym-coach');
    }

    /**
     * Send a message via Baileys WhatsApp
     */
    public function sendMessage(string $phoneNumber, string $message, array $options = [])
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->serviceUrl . '/api/send-message', [
                'session' => $this->sessionName,
                'phone' => $this->formatPhoneNumber($phoneNumber),
                'message' => $message,
                'options' => $options
            ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Baileys message sent successfully', [
                    'phone' => $phoneNumber,
                    'message_id' => $data['messageId'] ?? null
                ]);
                return $data;
            } else {
                Log::error('Baileys message failed', [
                    'phone' => $phoneNumber,
                    'error' => $response->body()
                ]);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('Baileys service error', [
                'phone' => $phoneNumber,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send media message via Baileys WhatsApp
     */
    public function sendMedia(string $phoneNumber, string $mediaUrl, string $caption = '', string $type = 'image')
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->serviceUrl . '/api/send-media', [
                'session' => $this->sessionName,
                'phone' => $this->formatPhoneNumber($phoneNumber),
                'media' => $mediaUrl,
                'caption' => $caption,
                'type' => $type
            ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Baileys media sent successfully', [
                    'phone' => $phoneNumber,
                    'media_url' => $mediaUrl,
                    'message_id' => $data['messageId'] ?? null
                ]);
                return $data;
            } else {
                Log::error('Baileys media failed', [
                    'phone' => $phoneNumber,
                    'media_url' => $mediaUrl,
                    'error' => $response->body()
                ]);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('Baileys media service error', [
                'phone' => $phoneNumber,
                'media_url' => $mediaUrl,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Check if Baileys service is available
     */
    public function isAvailable()
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(5)->get($this->serviceUrl . '/api/status');

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Baileys service unavailable', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get session status
     */
    public function getSessionStatus()
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(10)->get($this->serviceUrl . '/api/session/' . $this->sessionName . '/status');

            if ($response->successful()) {
                return $response->json();
            }
            return false;
        } catch (\Exception $e) {
            Log::error('Baileys session status error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Initialize or restart session
     */
    public function initializeSession()
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->serviceUrl . '/api/session/initialize', [
                'session' => $this->sessionName
            ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Baileys session initialized', [
                    'session' => $this->sessionName,
                    'qr_code' => $data['qrCode'] ?? null
                ]);
                return $data;
            }
            return false;
        } catch (\Exception $e) {
            Log::error('Baileys session initialization error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get QR code for session
     */
    public function getQrCode()
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(10)->get($this->serviceUrl . '/api/session/' . $this->sessionName . '/qr');

            if ($response->successful()) {
                $data = $response->json();
                return $data['qrCode'] ?? null;
            }
            return null;
        } catch (\Exception $e) {
            Log::error('Baileys QR code error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Format phone number for WhatsApp
     */
    private function formatPhoneNumber(string $phoneNumber)
    {
        // Remove all non-numeric characters
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Add country code if not present (assuming +1 for US)
        if (strlen($phoneNumber) === 10) {
            $phoneNumber = '1' . $phoneNumber;
        }
        
        return $phoneNumber;
    }
}
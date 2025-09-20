<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AIImageService
{
    private $apiKey;
    private $model;
    private $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
        $this->model = config('services.openai.model', 'dall-e-3');
        $this->baseUrl = config('services.openai.base_url', 'https://api.openai.com/v1');
    }

    /**
     * Generate exercise illustration based on user's selfie and exercise description
     */
    public function generateExerciseImage($userSelfiePath, $exerciseDescription, $userId)
    {
        try {
            // Analyze the user's selfie to understand their body type and form
            $userAnalysis = $this->analyzeUserImage($userSelfiePath);
            
            // Create a detailed prompt for the AI
            $prompt = $this->buildExercisePrompt($exerciseDescription, $userAnalysis);
            
            // Generate the image
            $imageUrl = $this->generateImage($prompt);
            
            if ($imageUrl) {
                // Download and store the generated image
                $localPath = $this->storeGeneratedImage($imageUrl, $userId, $exerciseDescription);
                return $localPath;
            }
            
            return null;
            
        } catch (\Exception $e) {
            Log::error('AI Image Generation Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Analyze user's selfie to understand body type and current form
     */
    private function analyzeUserImage($imagePath)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/chat/completions', [
                'model' => 'gpt-4-vision-preview',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => 'Analyze this person\'s body type, fitness level, and current form. Provide a brief description focusing on: 1) Body type (athletic, average, etc.), 2) Fitness level (beginner, intermediate, advanced), 3) Any visible form issues or strengths. Keep it concise for exercise illustration purposes.'
                            ],
                            [
                                'type' => 'image_url',
                                'image_url' => [
                                    'url' => $this->getImageDataUrl($imagePath)
                                ]
                            ]
                        ]
                    ]
                ],
                'max_tokens' => 200
            ]);

            if ($response->successful()) {
                return $response->json()['choices'][0]['message']['content'];
            }
            
            return 'athletic build, intermediate fitness level';
            
        } catch (\Exception $e) {
            Log::error('User Image Analysis Error: ' . $e->getMessage());
            return 'athletic build, intermediate fitness level';
        }
    }

    /**
     * Build detailed prompt for exercise illustration
     */
    private function buildExercisePrompt($exerciseDescription, $userAnalysis)
    {
        $basePrompt = "Create a detailed, professional fitness illustration showing a person performing: {$exerciseDescription}. ";
        
        $userContext = "The person should match this description: {$userAnalysis}. ";
        
        $styleGuidelines = "Style: Clean, modern fitness illustration, similar to exercise app graphics. ";
        $technicalDetails = "Show proper form, muscle engagement, and correct positioning. ";
        $visualSpecs = "High quality, 1024x1024 pixels, professional fitness photography style, good lighting, clear anatomy, motivational and educational tone.";
        
        return $basePrompt . $userContext . $styleGuidelines . $technicalDetails . $visualSpecs;
    }

    /**
     * Generate image using OpenAI DALL-E
     */
    private function generateImage($prompt)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/images/generations', [
                'model' => $this->model,
                'prompt' => $prompt,
                'n' => 1,
                'size' => '1024x1024',
                'quality' => 'hd',
                'style' => 'natural'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['data'][0]['url'] ?? null;
            }
            
            Log::error('Image Generation Failed: ' . $response->body());
            return null;
            
        } catch (\Exception $e) {
            Log::error('Image Generation Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Download and store the generated image locally
     */
    private function storeGeneratedImage($imageUrl, $userId, $exerciseDescription)
    {
        try {
            $imageData = Http::get($imageUrl)->body();
            
            $filename = 'ai_generated_' . $userId . '_' . time() . '_' . str_slug($exerciseDescription) . '.png';
            $path = 'ai-generated/' . $filename;
            
            Storage::disk('public')->put($path, $imageData);
            
            // Store metadata in database
            \App\Models\AIGeneratedImage::create([
                'user_id' => $userId,
                'exercise_description' => $exerciseDescription,
                'image_path' => $path,
                'prompt_used' => $this->getLastPrompt(),
                'generated_at' => now()
            ]);
            
            return $path;
            
        } catch (\Exception $e) {
            Log::error('Image Storage Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Convert local image to data URL for API
     */
    private function getImageDataUrl($imagePath)
    {
        $fullPath = Storage::disk('public')->path($imagePath);
        
        if (!file_exists($fullPath)) {
            return null;
        }
        
        $imageData = file_get_contents($fullPath);
        $mimeType = mime_content_type($fullPath);
        
        return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
    }

    /**
     * Get the last used prompt (for database storage)
     */
    private function getLastPrompt()
    {
        return session('last_ai_prompt', 'Exercise illustration prompt');
    }

    /**
     * Set the current prompt in session
     */
    public function setPrompt($prompt)
    {
        session(['last_ai_prompt' => $prompt]);
    }

    /**
     * Generate a quick exercise tip image
     */
    public function generateExerciseTipImage($exerciseName, $tip)
    {
        try {
            $prompt = "Create a motivational fitness tip illustration for '{$exerciseName}'. ";
            $prompt .= "Tip: {$tip}. ";
            $prompt .= "Style: Clean, modern fitness graphic with text overlay, motivational colors, professional fitness app style, 1024x1024 pixels.";
            
            $this->setPrompt($prompt);
            
            $imageUrl = $this->generateImage($prompt);
            
            if ($imageUrl) {
                $filename = 'tip_' . str_slug($exerciseName) . '_' . time() . '.png';
                $path = 'ai-generated/tips/' . $filename;
                
                $imageData = Http::get($imageUrl)->body();
                Storage::disk('public')->put($path, $imageData);
                
                return $path;
            }
            
            return null;
            
        } catch (\Exception $e) {
            Log::error('Tip Image Generation Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Check if AI service is available
     */
    public function isAvailable()
    {
        return !empty($this->apiKey);
    }

    /**
     * Get service status
     */
    public function getStatus()
    {
        return [
            'available' => $this->isAvailable(),
            'model' => $this->model,
            'api_configured' => !empty($this->apiKey)
        ];
    }
}
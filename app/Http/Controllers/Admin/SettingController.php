<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'general' => [
                'app_name' => config('app.name'),
                'app_url' => config('app.url'),
                'timezone' => config('app.timezone'),
                'locale' => config('app.locale'),
            ],
            'whatsapp' => [
                'access_token' => config('services.whatsapp.access_token'),
                'phone_number_id' => config('services.whatsapp.phone_number_id'),
                'app_secret' => config('services.whatsapp.app_secret'),
                'verify_token' => config('services.whatsapp.verify_token'),
                'api_version' => config('services.whatsapp.version'),
            ],
            'notifications' => [
                'email_notifications' => true,
                'whatsapp_notifications' => true,
                'session_reminders' => true,
                'feedback_requests' => true,
            ],
            'security' => [
                'session_lifetime' => config('session.lifetime'),
                'password_timeout' => 10800,
                'max_login_attempts' => 5,
                'lockout_duration' => 300,
            ],
            'backup' => [
                'auto_backup' => true,
                'backup_frequency' => 'daily',
                'retention_days' => 30,
                'backup_location' => 'local',
            ]
        ];

        return view('admin.modules.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        try {
            // Handle WhatsApp Business API settings
            if ($request->has('whatsapp_api_url')) {
                $this->updateWhatsAppSettings($request);
            }
            
            // Handle Baileys settings
            if ($request->has('baileys_service_url')) {
                $this->updateBaileysSettings($request);
            }
            
            // Handle general settings
            if ($request->has('system_name')) {
                $this->updateGeneralSettings($request);
            }

            return response()->json(['success' => true, 'message' => 'Settings updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update settings: ' . $e->getMessage()]);
        }
    }

    private function updateGeneralSettings(Request $request)
    {
        // Update general settings logic
        $settings = $request->validate([
            'app_name' => 'required|string|max:255',
            'app_url' => 'required|url',
            'timezone' => 'required|string',
            'locale' => 'required|string|size:2',
        ]);

        // In a real application, you would save these to a settings table or config file
        // For now, we'll just validate and return success
    }

    private function updateWhatsAppSettings(Request $request)
    {
        $settings = $request->validate([
            'whatsapp_api_url' => 'nullable|url',
            'whatsapp_access_token' => 'nullable|string',
            'whatsapp_phone_number_id' => 'nullable|string',
            'whatsapp_verify_token' => 'nullable|string',
            'whatsapp_auto_reply' => 'nullable|boolean',
        ]);

        // Update .env file or config cache
        $this->updateEnvFile([
            'WHATSAPP_API_URL' => $settings['whatsapp_api_url'] ?? '',
            'WHATSAPP_ACCESS_TOKEN' => $settings['whatsapp_access_token'] ?? '',
            'WHATSAPP_PHONE_NUMBER_ID' => $settings['whatsapp_phone_number_id'] ?? '',
            'WHATSAPP_VERIFY_TOKEN' => $settings['whatsapp_verify_token'] ?? '',
        ]);
    }

    private function updateBaileysSettings(Request $request)
    {
        $settings = $request->validate([
            'baileys_service_url' => 'nullable|url',
            'baileys_api_key' => 'nullable|string',
            'baileys_session_name' => 'nullable|string',
            'baileys_enabled' => 'nullable|boolean',
        ]);

        // Update .env file or config cache
        $this->updateEnvFile([
            'BAILEYS_SERVICE_URL' => $settings['baileys_service_url'] ?? '',
            'BAILEYS_API_KEY' => $settings['baileys_api_key'] ?? '',
            'BAILEYS_SESSION_NAME' => $settings['baileys_session_name'] ?? '',
            'BAILEYS_ENABLED' => $settings['baileys_enabled'] ? 'true' : 'false',
        ]);
    }

    private function updateEnvFile(array $settings)
    {
        $envPath = base_path('.env');
        
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);
            
            foreach ($settings as $key => $value) {
                $pattern = "/^{$key}=.*/m";
                $replacement = "{$key}={$value}";
                
                if (preg_match($pattern, $envContent)) {
                    $envContent = preg_replace($pattern, $replacement, $envContent);
                } else {
                    $envContent .= "\n{$replacement}";
                }
            }
            
            file_put_contents($envPath, $envContent);
        }
    }

    private function updateNotificationSettings(Request $request)
    {
        $settings = $request->validate([
            'email_notifications' => 'boolean',
            'whatsapp_notifications' => 'boolean',
            'session_reminders' => 'boolean',
            'feedback_requests' => 'boolean',
        ]);

        // Update notification settings logic
    }

    private function updateSecuritySettings(Request $request)
    {
        $settings = $request->validate([
            'session_lifetime' => 'required|integer|min:1',
            'password_timeout' => 'required|integer|min:0',
            'max_login_attempts' => 'required|integer|min:1|max:10',
            'lockout_duration' => 'required|integer|min:60',
        ]);

        // Update security settings logic
    }

    private function updateBackupSettings(Request $request)
    {
        $settings = $request->validate([
            'auto_backup' => 'boolean',
            'backup_frequency' => 'required|in:daily,weekly,monthly',
            'retention_days' => 'required|integer|min:1|max:365',
            'backup_location' => 'required|in:local,s3,spaces',
        ]);

        // Update backup settings logic
    }
} 
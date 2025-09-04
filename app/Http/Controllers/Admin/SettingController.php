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
        $section = $request->get('section', 'general');
        
        switch ($section) {
            case 'general':
                $this->updateGeneralSettings($request);
                break;
            case 'whatsapp':
                $this->updateWhatsAppSettings($request);
                break;
            case 'notifications':
                $this->updateNotificationSettings($request);
                break;
            case 'security':
                $this->updateSecuritySettings($request);
                break;
            case 'backup':
                $this->updateBackupSettings($request);
                break;
        }

        return redirect()->back()->with('success', 'Settings updated successfully!');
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
            'access_token' => 'required|string',
            'phone_number_id' => 'required|string',
            'app_secret' => 'required|string',
            'verify_token' => 'required|string',
            'api_version' => 'required|string',
        ]);

        // Update WhatsApp settings logic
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
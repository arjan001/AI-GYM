<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class IntegrationController extends Controller
{
    public function index()
    {
        $integrations = [
            'whatsapp' => [
                'name' => 'WhatsApp Business API',
                'status' => $this->checkWhatsAppStatus(),
                'config' => [
                    'access_token' => config('services.whatsapp.access_token'),
                    'phone_number_id' => config('services.whatsapp.phone_number_id'),
                    'app_secret' => config('services.whatsapp.app_secret'),
                    'verify_token' => config('services.whatsapp.verify_token'),
                    'api_version' => config('services.whatsapp.version'),
                ]
            ],
            'storage' => [
                'name' => 'File Storage',
                'status' => $this->checkStorageStatus(),
                'config' => [
                    'driver' => config('filesystems.default'),
                    'disk' => config('filesystems.disks.local.root'),
                    'url' => config('app.url'),
                ]
            ],
            'database' => [
                'name' => 'Database',
                'status' => $this->checkDatabaseStatus(),
                'config' => [
                    'connection' => config('database.default'),
                    'host' => config('database.connections.mysql.host'),
                    'database' => config('database.connections.mysql.database'),
                    'port' => config('database.connections.mysql.port'),
                ]
            ]
        ];

        return view('admin.modules.integrations', compact('integrations'));
    }

    public function testWhatsApp(Request $request)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.whatsapp.access_token'),
                'Content-Type' => 'application/json',
            ])->get('https://graph.facebook.com/v' . config('services.whatsapp.version') . '/' . config('services.whatsapp.phone_number_id'));

            if ($response->successful()) {
                return response()->json(['status' => 'success', 'message' => 'WhatsApp API connection successful']);
            } else {
                return response()->json(['status' => 'error', 'message' => 'WhatsApp API connection failed: ' . $response->body()]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'WhatsApp API connection failed: ' . $e->getMessage()]);
        }
    }

    public function testStorage(Request $request)
    {
        try {
            $testFile = 'test_' . time() . '.txt';
            $testContent = 'Integration test file created at ' . now();
            
            \Storage::disk('local')->put($testFile, $testContent);
            $retrieved = \Storage::disk('local')->get($testFile);
            \Storage::disk('local')->delete($testFile);
            
            if ($retrieved === $testContent) {
                return response()->json(['status' => 'success', 'message' => 'Storage connection successful']);
            } else {
                return response()->json(['status' => 'error', 'message' => 'Storage test failed']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Storage connection failed: ' . $e->getMessage()]);
        }
    }

    public function testDatabase(Request $request)
    {
        try {
            \DB::connection()->getPdo();
            $result = \DB::select('SELECT 1 as test');
            
            if ($result && $result[0]->test == 1) {
                return response()->json(['status' => 'success', 'message' => 'Database connection successful']);
            } else {
                return response()->json(['status' => 'error', 'message' => 'Database test failed']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Database connection failed: ' . $e->getMessage()]);
        }
    }

    private function checkWhatsAppStatus()
    {
        return !empty(config('services.whatsapp.access_token')) && 
               !empty(config('services.whatsapp.phone_number_id'));
    }

    private function checkStorageStatus()
    {
        return \Storage::disk('local')->exists('.') || 
               \Storage::disk('local')->makeDirectory('test');
    }

    private function checkDatabaseStatus()
    {
        try {
            \DB::connection()->getPdo();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
} 
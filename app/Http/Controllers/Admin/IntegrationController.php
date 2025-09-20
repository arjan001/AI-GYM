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
            'baileys' => [
                'name' => 'Baileys WhatsApp',
                'status' => $this->checkBaileysStatus(),
                'config' => [
                    'service_url' => config('services.baileys.service_url'),
                    'api_key' => config('services.baileys.api_key'),
                    'session_name' => config('services.baileys.session_name'),
                    'enabled' => config('services.baileys.enabled'),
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
                return response()->json(['success' => true, 'message' => 'WhatsApp API connection successful']);
            } else {
                return response()->json(['success' => false, 'message' => 'WhatsApp API connection failed: ' . $response->body()]);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'WhatsApp API connection failed: ' . $e->getMessage()]);
        }
    }

    public function testBaileys(Request $request)
    {
        try {
            $serviceUrl = config('services.baileys.service_url', 'http://localhost:3000');
            $apiKey = config('services.baileys.api_key');
            
            if (empty($apiKey)) {
                return response()->json(['success' => false, 'message' => 'Baileys API key not configured']);
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(10)->get($serviceUrl . '/api/status');

            if ($response->successful()) {
                $data = $response->json();
                return response()->json([
                    'success' => true, 
                    'message' => 'Baileys service connection successful',
                    'data' => $data
                ]);
            } else {
                return response()->json(['success' => false, 'message' => 'Baileys service connection failed: ' . $response->body()]);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Baileys service connection failed: ' . $e->getMessage()]);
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
                return response()->json(['success' => true, 'message' => 'Storage connection successful']);
            } else {
                return response()->json(['success' => false, 'message' => 'Storage test failed']);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Storage connection failed: ' . $e->getMessage()]);
        }
    }

    public function testDatabase(Request $request)
    {
        try {
            \DB::connection()->getPdo();
            $result = \DB::select('SELECT 1 as test');
            
            if ($result && $result[0]->test == 1) {
                return response()->json(['success' => true, 'message' => 'Database connection successful']);
            } else {
                return response()->json(['success' => false, 'message' => 'Database test failed']);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
        }
    }

    private function checkWhatsAppStatus()
    {
        return !empty(config('services.whatsapp.access_token')) && 
               !empty(config('services.whatsapp.phone_number_id'));
    }

    private function checkBaileysStatus()
    {
        return !empty(config('services.baileys.api_key')) && 
               !empty(config('services.baileys.service_url'));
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
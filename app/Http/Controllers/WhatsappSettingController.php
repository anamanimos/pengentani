<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use App\Models\Setting;
use App\Services\WaGatewayService;

class WhatsappSettingController extends Controller
{
    /**
     * Show the WhatsApp Connection Settings page.
     */
    public function index()
    {
        $status = 'unknown';
        $qrData = null;
        $jid = null;

        try {
            $statusData = WaGatewayService::getStatus();
            $status = $statusData['status'];
            $jid = $statusData['jid'];

            // If disconnected, we try to generate a QR code for login
            if ($status === 'disconnected') {
                $qrData = WaGatewayService::getLoginQr();
            }
        } catch (\Exception $e) {
            Log::error("Failed to connect to WA Gateway: " . $e->getMessage());
            $status = 'error';
        }

        $wa_proof_group_id = Setting::get('wa_proof_group_id');
        $gowa_api_version = WaGatewayService::getApiVersion();
        $gowa_base_url = WaGatewayService::getBaseUrl();
        $gowa_device_id = WaGatewayService::getDeviceId();
        
        $webhookLogs = [];
        $logPath = storage_path('logs/wa.txt');
        if (File::exists($logPath)) {
            // Get last 20 lines using a simple approach
            $lines = file($logPath);
            $webhookLogs = array_reverse(array_slice($lines, -20));
        }

        return view('whatsapp.index', compact(
            'status',
            'qrData',
            'jid',
            'wa_proof_group_id',
            'gowa_api_version',
            'gowa_base_url',
            'gowa_device_id',
            'webhookLogs'
        ));
    }

    /**
     * Save WhatsApp settings
     */
    public function saveSettings(Request $request)
    {
        $request->validate([
            'wa_proof_group_id' => 'nullable|string',
            'gowa_api_version' => 'nullable|in:v9,v10',
            'gowa_base_url' => 'nullable|url',
            'gowa_device_id' => 'nullable|string|max:100',
        ]);

        if ($request->has('wa_proof_group_id')) {
            Setting::set('wa_proof_group_id', $request->wa_proof_group_id);
        }
        if ($request->filled('gowa_api_version')) {
            Setting::set('gowa_api_version', $request->gowa_api_version);
        }
        if ($request->filled('gowa_base_url')) {
            Setting::set('gowa_base_url', rtrim($request->gowa_base_url, '/'));
        }
        if ($request->filled('gowa_device_id')) {
            Setting::set('gowa_device_id', $request->gowa_device_id);
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}

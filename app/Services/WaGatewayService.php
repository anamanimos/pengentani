<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WaGatewayService
{
    public static function getBaseUrl(): string
    {
        $url = Setting::get('gowa_base_url') ?: config('gowa.base_url', 'https://wag.nams.my.id');
        return rtrim($url, '/');
    }

    public static function getApiVersion(): string
    {
        $version = Setting::get('gowa_api_version') ?: config('gowa.api_version', 'v9');
        return in_array($version, ['v9', 'v10'], true) ? $version : 'v9';
    }

    public static function getDeviceId(): string
    {
        return Setting::get('gowa_device_id') ?: config('gowa.device_id', 'tanisync');
    }

    public static function client(?string $deviceId = null): PendingRequest
    {
        $deviceId = $deviceId ?: self::getDeviceId();
        $user = config('gowa.basic_user', 'admin');
        $pass = config('gowa.basic_pass', 'admin');

        return Http::withBasicAuth($user, $pass)
            ->withHeaders([
                'X-Device-Id' => $deviceId,
                'Content-Type' => 'application/json',
            ]);
    }

    public static function buildEndpoint(string $operation, ?string $deviceId = null): string
    {
        $baseUrl = self::getBaseUrl();
        $version = self::getApiVersion();
        $deviceId = $deviceId ?: self::getDeviceId();

        return match ($operation) {
            'status' => $version === 'v10'
                ? "{$baseUrl}/devices/{$deviceId}/status"
                : "{$baseUrl}/app/status",
            'login_qr' => $version === 'v10'
                ? "{$baseUrl}/devices/{$deviceId}/login"
                : "{$baseUrl}/app/login",
            'login_code' => $version === 'v10'
                ? "{$baseUrl}/devices/{$deviceId}/login/code"
                : "{$baseUrl}/app/login-with-code",
            'logout' => "{$baseUrl}/devices/{$deviceId}/logout",
            'reconnect' => "{$baseUrl}/devices/{$deviceId}/reconnect",
            'register_device' => "{$baseUrl}/devices",
            'send_message' => "{$baseUrl}/send/message",
            default => "{$baseUrl}/" . ltrim($operation, '/'),
        };
    }

    /**
     * Get device connection status.
     */
    public static function getStatus(): array
    {
        $deviceId = self::getDeviceId();
        $response = self::client($deviceId)->get(self::buildEndpoint('status', $deviceId));

        if ($response->status() === 404 && self::getApiVersion() === 'v10') {
            // Auto-register device on v10 if DEVICE_NOT_FOUND
            self::client($deviceId)->post(self::buildEndpoint('register_device', $deviceId), [
                'device_id' => $deviceId,
            ]);
            $response = self::client($deviceId)->get(self::buildEndpoint('status', $deviceId));
        }

        if (!$response->successful()) {
            return ['status' => 'disconnected', 'jid' => null];
        }

        $data = $response->json();
        $results = $data['results'] ?? [];

        if (!empty($results['is_connected']) && !empty($results['is_logged_in'])) {
            return [
                'status' => 'connected',
                'jid' => $results['jid'] ?? ($results['device_jid'] ?? null),
            ];
        }

        return ['status' => 'disconnected', 'jid' => null];
    }

    /**
     * Get QR login data and rewrite qr_link / qr to use dynamic GOWA_BASE_URL.
     */
    public static function getLoginQr(): ?array
    {
        $deviceId = self::getDeviceId();
        $response = self::client($deviceId)->get(self::buildEndpoint('login_qr', $deviceId));

        if (!$response->successful()) {
            return null;
        }

        $loginData = $response->json();
        $results = $loginData['results'] ?? null;

        if (!is_array($results)) {
            return null;
        }

        $baseUrl = self::getBaseUrl();
        foreach (['qr_link', 'qr'] as $key) {
            if (!empty($results[$key]) && is_string($results[$key])) {
                $parsed = parse_url($results[$key]);
                if (isset($parsed['path'])) {
                    $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
                    $results[$key] = $baseUrl . $parsed['path'] . $query;
                }
            }
        }

        return $results;
    }

    /**
     * Send a text message using the WA Gateway API.
     */
    public static function sendMessage(string $phone, string $message): bool
    {
        try {
            $isGroup = str_ends_with($phone, '@g.us');
            if (!str_contains($phone, '@')) {
                $phone = preg_replace('/[^0-9]/', '', $phone);
                if (substr($phone, 0, 1) === '0') {
                    $phone = '62' . substr($phone, 1);
                }
            }

            $deviceId = self::getDeviceId();
            $response = self::client($deviceId)->post(self::buildEndpoint('send_message', $deviceId), [
                'phone' => $phone,
                'message' => $message,
                'isGroup' => $isGroup,
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error("WA Gateway returned error: " . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error("Failed to send WA message: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Download media from GOWA using dynamic base URL and device_id.
     */
    public static function downloadMedia(string $mediaPath, ?string $deviceId = null): ?string
    {
        $deviceId = $deviceId ?: self::getDeviceId();
        $mediaUrl = str_starts_with($mediaPath, 'http://') || str_starts_with($mediaPath, 'https://')
            ? $mediaPath
            : self::getBaseUrl() . '/' . ltrim($mediaPath, '/');

        $response = self::client($deviceId)->timeout(30)->get($mediaUrl);

        return $response->successful() ? $response->body() : null;
    }

    /**
     * Defensive parser for list endpoints (compatible with v9 direct array & v10 pagination).
     */
    public static function normalizeListResponse(array $responseBody): array
    {
        $rawResults = $responseBody['results'] ?? $responseBody['data'] ?? [];

        if (isset($rawResults['data']) && is_array($rawResults['data'])) {
            return $rawResults['data'];
        }

        if (isset($rawResults['items']) && is_array($rawResults['items'])) {
            return $rawResults['items'];
        }

        if (is_array($rawResults) && array_is_list($rawResults)) {
            return $rawResults;
        }

        return [];
    }
}

<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    /**
     * Send a WhatsApp message using Fonnte API.
     *
     * @param  string  $target  Phone number(s) comma separated.
     * @param  string  $message  The text message to send.
     * @param  string|null  $token  The Fonnte API token (optional, will fetch from DB if null).
     * @return bool True if successful, false otherwise.
     */
    public function sendMessage(string $target, string $message, ?string $token = null): bool
    {
        $result = $this->sendWithDetails($target, $message, $token);

        return $result['status'] === true;
    }

    /**
     * Send a WhatsApp message with detailed status response.
     *
     * @param  string  $target  Phone number(s) comma separated.
     * @param  string  $message  The text message to send.
     * @param  string|null  $token  The Fonnte API token (optional, will fetch from DB if null).
     * @return array{status: bool, reason: string|null, message: string|null, raw: array|null}
     */
    public function sendWithDetails(string $target, string $message, ?string $token = null): array
    {
        if (empty($token)) {
            $token = Setting::where('group', 'whatsapp_gateway')
                ->where('key', 'wa_fonnte_token')
                ->value('value');
        }

        if (empty($token) || empty($target)) {
            Log::warning('Fonnte API: Missing token or target number.');

            return [
                'status' => false,
                'reason' => 'Token API atau nomor tujuan kosong.',
                'message' => null,
                'raw' => null,
            ];
        }

        try {
            $response = Http::timeout(20)->withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62', // Default to Indonesia
            ]);

            $body = $response->json();

            if ($response->successful() && isset($body['status']) && $body['status'] == true) {
                return [
                    'status' => true,
                    'reason' => null,
                    'message' => $body['message'] ?? 'Pesan berhasil dikirim.',
                    'raw' => $body,
                ];
            }

            Log::error('Fonnte API Error: '.json_encode($body));

            $reason = $body['reason'] ?? $body['message'] ?? 'Gagal mengirim pesan via Fonnte.';

            return [
                'status' => false,
                'reason' => $reason,
                'message' => null,
                'raw' => $body,
            ];
        } catch (\Exception $e) {
            Log::error('Fonnte API Exception: '.$e->getMessage());

            return [
                'status' => false,
                'reason' => 'Koneksi ke server Fonnte gagal: '.$e->getMessage(),
                'message' => null,
                'raw' => null,
            ];
        }
    }
}

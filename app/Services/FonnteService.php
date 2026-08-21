<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    /**
     * Send a WhatsApp message using Fonnte API.
     *
     * @param string $target Phone number(s) comma separated.
     * @param string $message The text message to send.
     * @param string|null $token The Fonnte API token (optional, will fetch from DB if null).
     * @return bool True if successful, false otherwise.
     */
    public function sendMessage(string $target, string $message, ?string $token = null): bool
    {
        if (empty($token)) {
            $token = \App\Models\Setting::where('group', 'whatsapp_gateway')
                                        ->where('key', 'wa_fonnte_token')
                                        ->value('value');
        }

        if (empty($token) || empty($target)) {
            Log::warning('Fonnte API: Missing token or target number.');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62', // Default to Indonesia
            ]);

            $body = $response->json();

            if ($response->successful() && isset($body['status']) && $body['status'] == true) {
                return true;
            }

            Log::error('Fonnte API Error: ' . json_encode($body));
            return false;
        } catch (\Exception $e) {
            Log::error('Fonnte API Exception: ' . $e->getMessage());
            return false;
        }
    }
}

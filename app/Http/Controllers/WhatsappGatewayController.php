<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WhatsappGatewayController extends Controller
{
    public function index()
    {
        $settings = Setting::where('group', 'whatsapp_gateway')->pluck('value', 'key')->toArray();

        // Default templates
        $defaultTemplateIn = "🔔 *Pemberitahuan Kehadiran*\n\nNama: [NAMA]\nKelas: [KELAS]\nWaktu Tap Masuk: [WAKTU]\nStatus: *[STATUS]*\n\n_Pesan otomatis dari Sistem Absensi Sekolah_";
        $defaultTemplateOut = "🔔 *Pemberitahuan Kehadiran*\n\nNama: [NAMA]\nKelas: [KELAS]\nWaktu Tap Pulang: [WAKTU]\nStatus: *[STATUS]*\n\n_Pesan otomatis dari Sistem Absensi Sekolah_";
        $defaultTemplateLate = "🔔 *Pemberitahuan Keterlambatan*\n\nNama: [NAMA]\nKelas: [KELAS]\nWaktu Tap Masuk: [WAKTU]\nStatus: *TERLAMBAT*\n\nMohon kerjasamanya agar siswa datang tepat waktu. Terima kasih.\n_Pesan otomatis dari Sistem Absensi Sekolah_";

        return view('whatsapp-gateway.index', compact('settings', 'defaultTemplateIn', 'defaultTemplateOut', 'defaultTemplateLate'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'wa_gateway_enabled' => 'nullable|boolean',
            'wa_fonnte_token' => 'nullable|string|max:255',
            'wa_template_in' => 'nullable|string',
            'wa_template_out' => 'nullable|string',
            'wa_template_late' => 'nullable|string',
            'wa_in_enabled' => 'nullable|boolean',
            'wa_out_enabled' => 'nullable|boolean',
            'wa_late_enabled' => 'nullable|boolean',
        ]);

        $keys = [
            'wa_gateway_enabled' => $request->has('wa_gateway_enabled') ? '1' : '0',
            'wa_fonnte_token' => $request->wa_fonnte_token ?? '',
            'wa_template_in' => $request->wa_template_in,
            'wa_template_out' => $request->wa_template_out,
            'wa_template_late' => $request->wa_template_late,
            'wa_in_enabled' => $request->has('wa_in_enabled') ? '1' : '0',
            'wa_out_enabled' => $request->has('wa_out_enabled') ? '1' : '0',
            'wa_late_enabled' => $request->has('wa_late_enabled') ? '1' : '0',
        ];

        foreach ($keys as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key, 'group' => 'whatsapp_gateway'],
                ['value' => $value, 'type' => 'string']
            );
        }

        return redirect()->route('whatsapp-gateway.index')->with('success', 'Pengaturan WhatsApp Gateway berhasil disimpan!');
    }

    public function checkDevice(Request $request)
    {
        $token = $request->token;
        if (! $token) {
            return response()->json(['status' => false, 'reason' => 'Token Fonnte tidak boleh kosong']);
        }

        try {
            $response = Http::timeout(15)->withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/device');

            return response()->json($response->json() ?? ['status' => false, 'reason' => 'Respon server Fonnte tidak valid.']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'reason' => 'Gagal terhubung ke Fonnte: '.$e->getMessage()]);
        }
    }

    public function disconnectDevice(Request $request)
    {
        $token = $request->token;
        if (! $token) {
            return response()->json(['status' => false, 'reason' => 'Token Fonnte tidak boleh kosong']);
        }

        try {
            $response = Http::timeout(15)->withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/disconnect');

            return response()->json($response->json() ?? ['status' => false, 'reason' => 'Respon server Fonnte tidak valid.']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'reason' => 'Gagal terhubung ke Fonnte: '.$e->getMessage()]);
        }
    }

    public function getQr(Request $request)
    {
        $token = $request->token;
        if (! $token) {
            return response()->json(['status' => false, 'reason' => 'Token Fonnte tidak boleh kosong']);
        }

        try {
            $response = Http::timeout(15)->withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/qr');

            return response()->json($response->json() ?? ['status' => false, 'reason' => 'Respon server Fonnte tidak valid.']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'reason' => 'Gagal terhubung ke Fonnte: '.$e->getMessage()]);
        }
    }

    public function sendTest(Request $request, FonnteService $fonnteService)
    {
        $request->validate([
            'number' => ['required', 'string', 'max:25'],
            'message' => ['required', 'string', 'max:1600'],
        ]);

        $number = preg_replace('/[^0-9]/', '', $request->number);

        if ($number === '') {
            return response()->json(['status' => false, 'reason' => 'Nomor tujuan tidak valid.']);
        }

        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        } elseif (str_starts_with($number, '8')) {
            $number = '62'.$number;
        }

        $result = $fonnteService->sendWithDetails($number, $request->message);

        if (! $result['status']) {
            $rawReason = $result['reason'] ?? '';
            $friendlyReason = 'Gagal mengirim pesan via Fonnte.';

            if (str_contains(strtolower($rawReason), 'disconnected') || str_contains(strtolower($rawReason), 'not connected')) {
                $friendlyReason = 'Perangkat WhatsApp berstatus disconnected (belum terhubung). Silakan scan QR code terlebih dahulu melalui tombol "Scan Device / QR".';
            } elseif (str_contains(strtolower($rawReason), 'expired')) {
                $friendlyReason = 'Masa aktif perangkat di Fonnte telah habis (device expired). Silakan aktifkan/perpanjang perangkat di dashboard Fonnte.';
            } elseif (str_contains(strtolower($rawReason), 'token') && str_contains(strtolower($rawReason), 'invalid')) {
                $friendlyReason = 'Token API Fonnte tidak valid atau belum terdaftar.';
            } elseif (! empty($rawReason)) {
                $friendlyReason = $rawReason;
            }

            return response()->json([
                'status' => false,
                'reason' => $friendlyReason,
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Pesan uji coba berhasil dikirim ke '.$number,
        ]);
    }
}

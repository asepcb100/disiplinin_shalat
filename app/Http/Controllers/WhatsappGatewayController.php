<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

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
        if (!$token) {
            return response()->json(['status' => false, 'reason' => 'Token Fonnte tidak boleh kosong']);
        }

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/device',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                'Authorization: ' . $token
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return response()->json(['status' => false, 'reason' => 'Gagal terhubung ke Fonnte: ' . $err]);
        }
        return response()->json(json_decode($response, true));
    }

    public function disconnectDevice(Request $request)
    {
        $token = $request->token;
        if (!$token) {
            return response()->json(['status' => false, 'reason' => 'Token Fonnte tidak boleh kosong']);
        }

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/disconnect',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                'Authorization: ' . $token
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return response()->json(['status' => false, 'reason' => 'Gagal terhubung ke Fonnte: ' . $err]);
        }
        return response()->json(json_decode($response, true));
    }

    public function getQr(Request $request)
    {
        $token = $request->token;
        if (!$token) {
            return response()->json(['status' => false, 'reason' => 'Token Fonnte tidak boleh kosong']);
        }

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/qr',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                'Authorization: ' . $token
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        return response()->json(json_decode($response, true));
    }
}

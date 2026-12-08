<?php

namespace App\Http\Middleware;

use App\Helpers\PhoneHelper;
use App\Models\Student;
use Closure;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\HttpFoundation\Response;

class ParentAccessMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Token otentikasi tidak ditemukan. Silakan verifikasi nomor HP terlebih dahulu.',
            ], 401);
        }

        try {
            $decrypted = Crypt::decryptString($token);
            $payload = json_decode($decrypted, true);

            if (! is_array($payload) || ! isset($payload['student_id'], $payload['phone'], $payload['exp'])) {
                throw new Exception('Invalid token payload structure.');
            }

            if (now()->timestamp > $payload['exp']) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Sesi Anda telah kedaluwarsa. Silakan verifikasi kembali nomor HP Anda.',
                ], 401);
            }

            $student = Student::with('classRoom')->find($payload['student_id']);

            if (! $student) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Data siswa tidak ditemukan di sistem.',
                ], 404);
            }

            if (! PhoneHelper::matches($student->parent_phone, $payload['phone'])) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Nomor HP orang tua telah berubah di sistem sekolah. Silakan verifikasi ulang.',
                ], 403);
            }

            $request->attributes->set('current_student', $student);
            $request->attributes->set('parent_phone', $payload['phone']);

            return $next($request);
        } catch (Exception) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Token otentikasi tidak valid atau rusak.',
            ], 401);
        }
    }
}

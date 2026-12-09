<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\FormatsStudentProfile;
use App\Http\Controllers\Controller;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudentAuthController extends Controller
{
    use FormatsStudentProfile;

    /**
     * Authenticate a student using NISN/NIS + date of birth and issue an API token.
     */
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'],
            'date_of_birth' => ['required', 'date'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        $this->ensureIsNotRateLimited($data['identifier'], $request->ip());

        $student = Student::with(['user', 'classRoom'])
            ->where('nisn', $data['identifier'])
            ->orWhere('nis', $data['identifier'])
            ->first();

        if (! $student || ! $student->user) {
            RateLimiter::hit($this->throttleKey($data['identifier'], $request->ip()));

            throw ValidationException::withMessages([
                'identifier' => 'NISN/NIS atau tanggal lahir tidak valid.',
            ]);
        }

        $dobInput = Carbon::parse($data['date_of_birth'])->format('Y-m-d');
        $dobActual = $student->date_of_birth
            ? Carbon::parse($student->date_of_birth)->format('Y-m-d')
            : null;

        if ($dobInput !== $dobActual) {
            RateLimiter::hit($this->throttleKey($data['identifier'], $request->ip()));

            throw ValidationException::withMessages([
                'date_of_birth' => 'NISN/NIS atau tanggal lahir tidak valid.',
            ]);
        }

        RateLimiter::clear($this->throttleKey($data['identifier'], $request->ip()));

        $user = $student->user;
        $user->forceFill(['last_login_at' => now()])->save();

        $deviceName = $data['device_name'] ?? 'student-app';
        $token = $user->createToken($deviceName)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $this->formatUser($user),
                'student' => $this->formatStudent($student),
            ],
        ]);
    }

    /**
     * Get the currently authenticated student.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $student = $user->student?->load('classRoom');

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $this->formatUser($user),
                'student' => $student ? $this->formatStudent($student) : null,
            ],
        ]);
    }

    /**
     * Revoke the token used for the current request.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }

    /**
     * Ensure the login attempt is not rate limited.
     */
    private function ensureIsNotRateLimited(string $identifier, ?string $ip): void
    {
        $key = $this->throttleKey($identifier, $ip);

        if (! RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'identifier' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    private function throttleKey(string $identifier, ?string $ip): string
    {
        return 'student-api-login|'.Str::transliterate(Str::lower($identifier).'|'.$ip);
    }
}

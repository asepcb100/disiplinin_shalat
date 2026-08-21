<?php

namespace App\Http\Requests\Auth;

use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudentLoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string'],
            'date_of_birth' => ['required', 'date'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $identifier = $this->input('identifier');
        $student = Student::where('nisn', $identifier)
                          ->orWhere('nis', $identifier)
                          ->first();

        if (! $student || ! $student->user) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'identifier' => 'NISN/NIS atau tanggal lahir tidak valid.',
            ]);
        }

        $dobInput = Carbon::parse($this->input('date_of_birth'))->format('Y-m-d');
        $dobActual = Carbon::parse($student->date_of_birth)->format('Y-m-d');

        if ($dobInput !== $dobActual) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'date_of_birth' => 'NISN/NIS atau tanggal lahir tidak valid.',
            ]);
        }

        Auth::login($student->user);

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'identifier' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('identifier')).'|'.$this->ip());
    }
}

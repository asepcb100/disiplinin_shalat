<?php

namespace App\Providers;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('super_admin')) {
                return true;
            }

            return null;
        });

        Event::listen(Login::class, function (Login $event) {
            $event->user->forceFill(['last_login_at' => now()])->saveQuietly();

            $log = [
                'user_id' => $event->user->id,
                'action' => 'login',
                'description' => $event->user->name.' berhasil login',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ];

            dispatch(function () use ($log): void {
                ActivityLog::create($log);
            })->afterResponse();
        });

        Event::listen(Logout::class, function (Logout $event) {
            $log = [
                'user_id' => $event->user?->id,
                'action' => 'logout',
                'description' => $event->user?->name.' logout',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ];

            dispatch(function () use ($log): void {
                ActivityLog::create($log);
            })->afterResponse();
        });

        Event::listen(Failed::class, function (Failed $event) {
            $log = [
                'user_id' => null,
                'action' => 'failed_login',
                'description' => 'Login gagal untuk: '.($event->credentials['email'] ?? $event->credentials['username'] ?? '-'),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'metadata' => [
                    'credential_key' => array_key_exists('email', ($event->credentials ?? [])) ? 'email' : 'username',
                ],
                'created_at' => now(),
            ];

            dispatch(function () use ($log): void {
                ActivityLog::create($log);
            })->afterResponse();
        });
    }
}

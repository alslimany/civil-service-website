<?php

namespace App\Providers;

use App\Support\AuditLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Events\RecoveryCodeReplaced;
use Laravel\Fortify\Events\RecoveryCodesGenerated;
use Laravel\Fortify\Events\TwoFactorAuthenticationConfirmed;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationEnabled;
use Laravel\Fortify\Events\ValidTwoFactorAuthenticationCodeProvided;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Event::listen(Login::class, fn (Login $event) => AuditLog::record('User logged in', $event->user, [], 'auth', 'login', $event->user));
        Event::listen(Logout::class, fn (Logout $event) => $event->user ? AuditLog::record('User logged out', $event->user, [], 'auth', 'logout', $event->user) : null);
        Event::listen(TwoFactorAuthenticationEnabled::class, fn (TwoFactorAuthenticationEnabled $event) => AuditLog::record('Two-factor authentication enabled', $event->user, [], 'auth', 'two-factor-enabled', $event->user));
        Event::listen(TwoFactorAuthenticationConfirmed::class, fn (TwoFactorAuthenticationConfirmed $event) => AuditLog::record('Two-factor authentication confirmed', $event->user, [], 'auth', 'two-factor-confirmed', $event->user));
        Event::listen(TwoFactorAuthenticationDisabled::class, fn (TwoFactorAuthenticationDisabled $event) => AuditLog::record('Two-factor authentication disabled', $event->user, [], 'auth', 'two-factor-disabled', $event->user));
        Event::listen(RecoveryCodesGenerated::class, fn (RecoveryCodesGenerated $event) => AuditLog::record('Recovery codes regenerated', $event->user, [], 'auth', 'recovery-codes-generated', $event->user));
        Event::listen(RecoveryCodeReplaced::class, fn (RecoveryCodeReplaced $event) => AuditLog::record('Recovery code used', $event->user, [], 'auth', 'recovery-code-replaced', $event->user));
        Event::listen(ValidTwoFactorAuthenticationCodeProvided::class, fn (ValidTwoFactorAuthenticationCodeProvided $event) => AuditLog::record('Two-factor challenge passed', $event->user, [], 'auth', 'two-factor-login', $event->user));

        Paginator::useTailwind();
        Vite::prefetch(concurrency: 3);
    }
}

<?php

namespace App\Providers;

use App\Listeners\LogFailedPush;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use NotificationChannels\WebPush\Events\NotificationFailed;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Política única del ecosistema: la del Dashboard (plan de perfil único).
        Password::defaults(function () {
            $rule = Password::min(12)->mixedCase()->numbers()->symbols();

            return $this->app->isProduction() ? $rule->uncompromised() : $rule;
        });

        Gate::define('approve-accounts', fn (User $user): bool => $user->canApprove());

        // Calendario oficial: lo edita quien administra el portal (mismos roles que aprueban cuentas).
        Gate::define('manage-calendar', fn (User $user): bool => $user->canApprove());

        Event::listen(NotificationFailed::class, LogFailedPush::class);

        // Temayin IA: cada pregunta llama a un proveedor externo (con la clave de la persona).
        RateLimiter::for('temayin-chat', fn (Request $request) => Limit::perMinute((int) config('ecosistema.temayin.limite_por_minuto', 6))->by((string) ($request->user()?->id ?: $request->ip())));
        RateLimiter::for('register', fn (Request $request) => Limit::perHour(10)->by($request->ip()));
        RateLimiter::for('two-factor', fn (Request $request) => Limit::perMinute(10)->by((string) $request->user()?->id));
        RateLimiter::for('ecosystem-sso', fn (Request $request) => Limit::perMinute(60)->by($request->ip()));
        RateLimiter::for('access-request', fn (Request $request) => Limit::perHour(10)->by((string) $request->user()?->id));
        RateLimiter::for('avatar-upload', fn (Request $request) => Limit::perHour(20)->by((string) $request->user()?->id));
        RateLimiter::for('avatar-view', fn (Request $request) => Limit::perMinute(600)->by((string) $request->user()?->id));
        RateLimiter::for('push-write', fn (Request $request) => Limit::perMinute(20)->by((string) $request->user()?->id));
        RateLimiter::for('ecosystem-bridge', fn (Request $request) => Limit::perMinute(240)->by($request->ip()));
        RateLimiter::for('calendar-write', fn (Request $request) => Limit::perMinute(30)->by((string) $request->user()?->id));
        RateLimiter::for('tutorials', fn (Request $request) => Limit::perMinute(600)->by((string) ($request->user()?->id ?? $request->ip())));
        RateLimiter::for('approvals', fn (Request $request) => Limit::perMinute(30)->by((string) $request->user()?->id));
    }
}

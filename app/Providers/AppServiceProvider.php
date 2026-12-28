<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        // ---- Rate limiting (Modul 08: OWASP API2, API4, API6) ----
        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(60)
                ->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('login', function (Request $request): Limit {
            // 5 percobaan/menit per kombinasi email + IP (hambat brute force tanpa memblokir 1 IP kampus)
            $email = strtolower((string) $request->input('email'));

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        RateLimiter::for('tickets', function (Request $request): Limit {
            return Limit::perMinute(10)
                ->by('ticket:'.($request->user()?->id ?: $request->ip()));
        });

        // ---- Otorisasi tingkat fungsi (Gate / RBAC) ----
        Gate::define('manage-services', fn (User $user): bool => $user->hasRole(User::ROLE_ADMIN));

        // ---- Paksa HTTPS di produksi (Modul 08: Perlindungan Data) ----
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}

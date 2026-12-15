<?php

namespace App\Providers;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
    $showWaitMessage = static function (Request $request, array $headers): RedirectResponse {
        $seconds = (int) $headers['Retry-After'];

        return redirect()->route('verification.notice')
            ->withErrors(['code' => "Terlalu banyak permintaan. Coba lagi dalam {$seconds} detik."]);
    };

    RateLimiter::for('verify-email-code', static function (Request $request) use ($showWaitMessage): Limit {
        return Limit::perMinutes(10, 5)
            ->by($request->user()->getAuthIdentifier())
            ->response($showWaitMessage);
    });

    RateLimiter::for('resend-email-code', static function (Request $request) use ($showWaitMessage): Limit {
        return Limit::perMinute(1)
            ->by($request->user()->getAuthIdentifier())
            ->response($showWaitMessage);
    });
}

    
}

<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // ==========================================
        // PRÁCTICA 7: RATE LIMITERS
        // ==========================================
        
        // Limite para el login: 5 intentos por minuto por IP+email
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(
                $request->input('email') . '|' . $request->ip()
            )->response(function () {
                return response()->json([
                    'mensaje' => 'Demasiados intentos. Espera 1 minuto.',
                    'retry_after' => 60
                ], 429);
            });
        });

        // Limite para API general: 60 peticiones por minuto por usuario
        RateLimiter::for('api', function (Request $request) {
            return $request->user()
                ? Limit::perMinute(60)->by($request->user()->id)
                : Limit::perMinute(10)->by($request->ip());
        });

        // Limite estricto para endpoints sensibles: 3 por hora
        RateLimiter::for('sensible', function (Request $request) {
            return Limit::perHour(3)->by($request->ip());
        });

        // ==========================================
        // PRÁCTICA 6: VISTAS Y LIMITADOR DE FORTIFY
        // ==========================================
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id') ?: $request->ip());
        });

        Fortify::twoFactorChallengeView(function () {
            return view('auth.two-factor-challenge');
        });

        Fortify::loginView(function () {
            return redirect('/login-test');
        });
    }
}
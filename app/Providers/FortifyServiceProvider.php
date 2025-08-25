<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\RegisterResponse;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // === Rate limiters requeridos por config/fortify.php ===
        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;
            return [
                // 5 intentos por minuto por combinación email+IP
                Limit::perMinute(5)->by($email.$request->ip()),
            ];
        });

        $this->app->singleton(RegisterResponse::class, function () {
            return new class implements RegisterResponse {
                public function toResponse($request)
                {
                    return redirect()->route('otp.verify.form');
                }
            };
        });

        RateLimiter::for('two-factor', function (Request $request) {
            $userId = optional($request->user())->id ?? $request->session()->get('login.id');
            return [
                // 5 intentos por minuto por usuario/sesión
                Limit::perMinute(5)->by($userId ?: $request->ip()),
            ];
        });

        // === Vistas y acciones Fortify ===
        Fortify::loginView(fn () => view('auth.login'));
        Fortify::registerView(fn () => view('auth.register'));
        Fortify::createUsersUsing(CreateNewUser::class);
    }
}

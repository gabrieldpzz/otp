<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureOtpVerified
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Permite libre acceso a las rutas del flujo OTP para que se vean los botones
        if ($request->routeIs('otp.*')) {
            return $next($request);
        }

        // Si no está verificado, envía a la pantalla OTP
        if ($user && is_null($user->otp_verified_at)) {
            return redirect()->route('otp.verify.form')
                ->with('status', 'Debes verificar el código OTP antes de continuar.');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use OTPHP\TOTP;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Writer;

class TotpController extends Controller
{
    /**
     * Pantalla de configuración TOTP:
     * - Genera secreto si no existe (y lo guarda CIFRADO).
     * - Muestra QR (SVG) y formulario para activar (ingresar código).
     */
    public function setup(Request $request)
    {
        $user = $request->user();

        // Obtener/crear secreto (guardado CIFRADO). Fallback si estaba en claro.
        if (!$user->totp_secret) {
            $totp = TOTP::create(); // secret aleatorio
            $totp->setLabel($user->email);
            $totp->setIssuer(config('app.name', 'Laravel OTP'));

            $secret = $totp->getSecret();                // claro
            $user->totp_secret = Crypt::encryptString($secret); // cifrado
            $user->save();
        } else {
            // Puede estar cifrado o en claro (si se creó antes de cifrar).
            try {
                $secret = Crypt::decryptString($user->totp_secret);
            } catch (\Throwable $e) {
                $secret = $user->totp_secret; // estaba en claro
                $user->totp_secret = Crypt::encryptString($secret); // re-cifrar para dejar consistente
                $user->save();
            }
            $totp = TOTP::create($secret);
            $totp->setLabel($user->email);
            $totp->setIssuer(config('app.name', 'Laravel OTP'));
        }

        // otpauth:// URI para apps (Google Authenticator)
        $otpauth = $totp->getProvisioningUri();

        // QR en SVG (no requiere GD/Imagick)
        $renderer = new ImageRenderer(
            new RendererStyle(260),
            new SvgImageBackEnd()
        );
        $writer   = new Writer($renderer);
        $qrSvg    = base64_encode($writer->writeString($otpauth));
        $qrDataUri = 'data:image/svg+xml;base64,'.$qrSvg;

        return view('totp.setup', compact('qrDataUri'));
    }

    /**
     * Activar TOTP: el usuario ingresa el código de 6 dígitos.
     * Verificamos con ventana de tolerancia y marcamos activado.
     */
    public function enable(Request $request)
    {
        $request->validate(['code' => ['required','digits:6']]);

        $user = $request->user();
        if (!$user->totp_secret) {
            return back()->withErrors(['code' => 'No hay secreto TOTP asociado. Recarga la página y vuelve a intentar.']);
        }

        // Desencriptar con fallback a texto plano (y re-cifrar si era el caso)
        try {
            $secret = Crypt::decryptString($user->totp_secret);
        } catch (\Throwable $e) {
            $secret = $user->totp_secret; // estaba en claro
            $user->totp_secret = Crypt::encryptString($secret);
            $user->save();
        }

        $totp = TOTP::create($secret);

        // ventana=1 => tolerancia ±30s
        if (! $totp->verify($request->input('code'), null, 1)) {
            return back()->withErrors(['code' => 'Código inválido. Inténtalo de nuevo.']);
        }

        // marca activado (puedes usar esta bandera en middleware)
        $user->forceFill(['totp_enabled_at' => now()])->save();

        return redirect()->route('home')->with('status', 'TOTP activado correctamente.');
    }

    /**
     * Desactivar TOTP (borra secreto y marca).
     */
    public function disable(Request $request)
    {
        $user = $request->user();
        $user->forceFill([
            'totp_secret'     => null,
            'totp_enabled_at' => null,
        ])->save();

        return back()->with('status', 'TOTP desactivado.');
    }

    /**
     * (Opcional) Reto TOTP después de login si está activo.
     * Úsalo con un middleware que redirija aquí cuando falte validar.
     */
    public function challengeForm()
    {
        return view('totp.challenge');
    }

    /**
     * (Opcional) Verifica el código del reto post-login.
     * Si falla, cierra sesión; si pasa, marca la sesión como verificada.
     */
    public function challengeVerify(Request $request)
    {
        $request->validate(['code' => ['required','digits:6']]);

        $user = Auth::user();
        if (!$user || !$user->totp_secret) {
            return redirect()->route('home');
        }

        // Descifrar (con fallback)
        try {
            $secret = Crypt::decryptString($user->totp_secret);
        } catch (\Throwable $e) {
            $secret = $user->totp_secret;
            $user->totp_secret = Crypt::encryptString($secret);
            $user->save();
        }

        $totp = TOTP::create($secret);

        if (! $totp->verify($request->input('code'), null, 1)) {
            Auth::logout();
            return redirect('/login')->withErrors(['code' => 'TOTP inválido. Sesión cerrada.']);
        }

        // Marca la sesión actual como pasada (si usas middleware totp.enforced)
        session(['totp_passed' => true]);

        return redirect()->route('home');
    }
}

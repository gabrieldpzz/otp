<?php

namespace App\Http\Controllers;

use App\Mail\OtpCodeMail;
use App\Models\OtpCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;

class OtpController extends Controller
{
    public function send()
    {
        $user = Auth::user();
        $code = (string) random_int(100000, 999999);

        OtpCode::updateOrCreate(
            ['user_id' => $user->id],
            ['code' => $code, 'expires_at' => now()->addMinutes(5)]
        );

        Mail::to($user->email)->send(new OtpCodeMail($user, $code));

        return redirect()->route('otp.verify.form')
            ->with('status', 'Se envió un código OTP a tu correo.');
    }

    public function showVerifyForm()
    {
        $user = Auth::user();

        // Si no hay OTP vigente, créalo y envíalo al entrar
        $existing = OtpCode::where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$existing) {
            $code = (string) random_int(100000, 999999);
            OtpCode::updateOrCreate(
                ['user_id' => $user->id],
                ['code' => $code, 'expires_at' => now()->addMinutes(5)]
            );
            Mail::to($user->email)->send(new OtpCodeMail($user, $code));
            session()->flash('status', 'Hemos enviado un código OTP a tu correo.');
        }

        return view('otp.verify');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = Auth::user();
        $otp  = OtpCode::where('user_id', $user->id)->first();

        if (!$otp) {
            return back()->withErrors(['code' => 'No hay un código activo. Reenviar.']);
        }

        if ($otp->code !== $request->code) {
            return back()->withErrors(['code' => 'Código incorrecto.'])->withInput();
        }

        if (Carbon::parse($otp->expires_at)->isPast()) {
            return back()->withErrors(['code' => 'El código expiró, reenvíalo.'])->withInput();
        }

        $user->forceFill(['otp_verified_at' => now()])->save();
        OtpCode::where('user_id', $user->id)->delete();

        return redirect()->route('home')->with('status', 'Verificación OTP exitosa.');
    }

    public function resend(Request $request)
    {
        $user = Auth::user();

        $last = OtpCode::where('user_id', $user->id)->latest()->first();
        if ($last && now()->diffInSeconds($last->created_at) < 60) {
            return back()->withErrors(['code' => 'Espera 1 minuto antes de reenviar.']);
        }

        $code = (string) random_int(100000, 999999);
        OtpCode::updateOrCreate(
            ['user_id' => $user->id],
            ['code' => $code, 'expires_at' => now()->addMinutes(5)]
        );

        Mail::to($user->email)->send(new OtpCodeMail($user, $code));

        return back()->with('status', 'Se envió un nuevo OTP a tu correo.');
    }
}

<?php

namespace App\Listeners;

use App\Mail\OtpCodeMail;
use App\Models\OtpCode;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOtpAfterRegistration
{
    public function handle(Registered $event): void
    {
        $user = $event->user;

        try {
            // 1) Generar y guardar OTP (5 minutos)
            $code = (string) random_int(100000, 999999);

            OtpCode::updateOrCreate(
                ['user_id' => $user->id],
                ['code' => $code, 'expires_at' => now()->addMinutes(5)]
            );

            // 2) Enviar correo
            Mail::to($user->email)->send(new OtpCodeMail($user, $code));

            Log::info('OTP enviado tras registro', ['user_id' => $user->id, 'email' => $user->email]);
        } catch (\Throwable $e) {
            Log::error('Fallo enviando OTP tras registro', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);
            // opcional: mostrar un mensaje suave al usuario en lugar de romper el flujo
        }
    }
}

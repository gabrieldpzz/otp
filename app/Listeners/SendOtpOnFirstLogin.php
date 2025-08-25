<?php

namespace App\Listeners;

use App\Mail\OtpCodeMail;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SendOtpOnFirstLogin
{
    public function handle(Login $event): void
    {
        $user = $event->user;

        $existing = DB::table('otp_codes')
            ->where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->first();

        if (!$existing) {
            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            DB::table('otp_codes')->insert([
                'user_id'    => $user->id,
                'code'       => $code,
                'expires_at' => Carbon::now()->addMinutes(5),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Mail::to($user->email)->send(new OtpCodeMail($user, $code));
        }
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\TotpController;


// Página pública de inicio (puedes dejar la de Laravel o tu propia vista)
Route::view('/', 'welcome');

// Página protegida para usuarios autenticados
Route::view('/home', 'home')
    ->middleware('auth')
    ->name('home');

Route::middleware(['auth'])->group(function () {
    // === OTP (sin otp.verified) ===
    Route::post('/otp/send',   [OtpController::class, 'send'])->name('otp.send');
    Route::get('/otp/verify',  [OtpController::class, 'showVerifyForm'])->name('otp.verify.form');
    Route::post('/otp/verify', [OtpController::class, 'verify'])->name('otp.verify');
    Route::post('/otp/resend', [OtpController::class, 'resend'])
        ->middleware('throttle:3,10') // 3 reenvíos cada 10 minutos
        ->name('otp.resend');

    // === HOME protegido por verificación ===
    Route::view('/home', 'home')->middleware('otp.verified')->name('home');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/totp/setup',   [TotpController::class, 'setup'])->name('totp.setup');
    Route::post('/totp/enable', [TotpController::class, 'enable'])->name('totp.enable');
    Route::post('/totp/disable',[TotpController::class, 'disable'])->name('totp.disable');

    // Opcional (reto post‑login si TOTP activo)
    Route::get('/totp/challenge',  [TotpController::class, 'challengeForm'])->name('totp.challenge.form');
    Route::post('/totp/challenge', [TotpController::class, 'challengeVerify'])->name('totp.challenge.verify');
});


// Nota: La ruta POST /logout la provee Fortify.
// En tu Blade usa: action="{{ route('logout') }}" con @csrf.

<?php

namespace App\Providers;

use App\Listeners\SendOtpAfterRegistration;
use App\Listeners\SendOtpOnFirstLogin;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AuthEventServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Event::listen(Registered::class, [SendOtpAfterRegistration::class, 'handle']);
        Event::listen(Login::class, [SendOtpOnFirstLogin::class, 'handle']);
    }
}

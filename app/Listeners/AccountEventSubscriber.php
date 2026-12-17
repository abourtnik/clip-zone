<?php

namespace App\Listeners;

use App\Events\Account\EmailUpdated;
use App\Events\Account\PasswordUpdated;
use App\Notifications\Account\PasswordUpdate;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Str;

class AccountEventSubscriber
{
    public function handleLogin(Login $event): void
    {
        $event->user->update([
            'last_login_at' => now(),
            'last_login_ip' => request()->getClientIp(),
        ]);
    }

    public function handleVerified(Verified $event): void
    {
        $event->user->update(['marketing_consented_at' => now()]);
    }

    public function handleUserPasswordUpdated(PasswordUpdated $event): void
    {
        $user = auth()->user();

        $user->update([
            'password' => $event->password,
        ]);

        $user->setRememberToken(Str::random(60));

        $user->notify(new PasswordUpdate);
    }

    public function handleUserEmailUpdated(EmailUpdated $event): void
    {
        $user = auth()->user();

        $user->update(['temporary_email' => $event->email]);

        $user->sendUpdatedEmailVerificationNotification();
    }
}

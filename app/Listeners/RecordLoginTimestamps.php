<?php

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Login;
use UnexpectedValueException;

class RecordLoginTimestamps
{
    public function handle(Login $event): void
    {
        if (! $event->user instanceof User) {
            throw new UnexpectedValueException('Login timestamp tracking requires an App\Models\User account.');
        }

        $event->user->forceFill([
            'last_login_at' => $event->user->login_at,
            'login_at' => now(),
        ])->save();
    }
}

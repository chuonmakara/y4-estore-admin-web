<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@gmail.com';
        $existingAccount = User::query()->where('email', $email)->first();
        $attributes = $existingAccount
            ? ['password' => Hash::make('88889999')]
            : [
                'name' => 'Demo Admin',
                'role' => 'Admin',
                'password' => Hash::make('88889999'),
            ];

        User::updateOrCreate(
            ['email' => $email],
            $attributes,
        );

        if ($existingAccount) {
            $this->command?->warn("{$email} already existed; only its password was reset.");

            return;
        }

        $this->command?->info('Demo Admin account created.');
    }
}

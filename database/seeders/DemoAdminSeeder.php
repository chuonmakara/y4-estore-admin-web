<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DemoAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@gmail.com';
        $attributes = [
            'name' => 'System Administrator',
            'password' => Hash::make('88889999'),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $attributes['role'] = 'Admin';
        }

        User::updateOrCreate(
            ['email' => $email],
            $attributes,
        );

        $this->command?->info('Demo Admin account ensured.');
    }
}

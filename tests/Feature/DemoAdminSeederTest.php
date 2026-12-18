<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoAdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_admin_is_created_with_a_hashed_password_and_existing_name_and_role_are_preserved(): void
    {
        $this->seed(DemoAdminSeeder::class);

        $admin = User::query()->where('email', 'admin@gmail.com')->firstOrFail();

        $this->assertSame('Demo Admin', $admin->name);
        $this->assertSame('Admin', $admin->role);
        $this->assertTrue(Hash::check('88889999', $admin->password));

        $this->post(route('login.store'), [
            'email' => 'admin@gmail.com',
            'password' => '88889999',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);

        $admin->forceFill([
            'name' => 'Existing Account Owner',
            'role' => 'Staff',
            'password' => Hash::make('existing-password'),
        ])->save();

        $this->seed(DemoAdminSeeder::class);

        $admin->refresh();
        $this->assertSame('Existing Account Owner', $admin->name);
        $this->assertSame('Staff', $admin->role);
        $this->assertTrue(Hash::check('existing-password', $admin->password));
        $this->assertDatabaseCount('users', 1);
    }
}

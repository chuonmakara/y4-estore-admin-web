<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LoginTimestampsTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_login_records_current_and_previous_login_timestamps(): void
    {
        $user = User::factory()->create([
            'password' => 'correct-password',
        ]);
        $firstLoginAt = Carbon::parse('2026-12-09 01:00:00');
        $secondLoginAt = Carbon::parse('2026-12-09 02:00:00');

        Carbon::setTestNow($firstLoginAt);

        try {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'correct-password',
            ])->assertRedirect(route('dashboard'));

            $this->assertDatabaseHas('users', [
                'id' => $user->id,
                'login_at' => $firstLoginAt->toDateTimeString(),
                'last_login_at' => null,
            ]);

            $this->post(route('logout'))->assertRedirect(route('login'));
            Carbon::setTestNow($secondLoginAt);

            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'correct-password',
            ])->assertRedirect(route('dashboard'));

            $this->assertDatabaseHas('users', [
                'id' => $user->id,
                'login_at' => $secondLoginAt->toDateTimeString(),
                'last_login_at' => $firstLoginAt->toDateTimeString(),
            ]);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_failed_login_does_not_record_login_timestamps(): void
    {
        $user = User::factory()->create([
            'password' => 'correct-password',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'login_at' => null,
            'last_login_at' => null,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_page_displays_all_configuration_sections(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('settings.index'))
            ->assertOk()
            ->assertSee('Store Information')
            ->assertSee('General Settings')
            ->assertSee('Notification Settings')
            ->assertSee('Security Settings')
            ->assertSee('Profile Settings');
    }

    public function test_store_information_and_general_settings_are_persisted(): void
    {
        $this->actingAs(User::factory()->create())
            ->patch(route('settings.store.update'), [
                'store_name' => 'Lotus Market',
                'contact_email' => 'hello@lotus.example',
                'contact_phone' => '+855 12 345 678',
                'address' => 'Phnom Penh',
                'currency' => 'KHR',
                'timezone' => 'Asia/Phnom_Penh',
            ])
            ->assertRedirect(route('settings.index'));

        $this->assertDatabaseHas('store_settings', [
            'id' => 1,
            'store_name' => 'Lotus Market',
            'contact_email' => 'hello@lotus.example',
            'contact_phone' => '+855 12 345 678',
            'address' => 'Phnom Penh',
            'currency' => 'KHR',
            'timezone' => 'Asia/Phnom_Penh',
        ]);
    }

    public function test_store_settings_reject_unknown_currency_and_time_zone(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('settings.index'))
            ->patch(route('settings.store.update'), [
                'store_name' => 'Lotus Market',
                'currency' => 'XXX',
                'timezone' => 'Mars/Olympus',
            ])
            ->assertRedirect(route('settings.index'))
            ->assertSessionHasErrors(['currency', 'timezone']);

        $this->assertDatabaseCount('store_settings', 0);
    }

    public function test_notification_preferences_are_saved_per_admin_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('settings.notifications.update'), [
                'order_updates' => '1',
            ])
            ->assertRedirect(route('settings.index'));

        $this->assertSame([
            'order_updates' => true,
            'low_stock_alerts' => false,
            'security_alerts' => false,
        ], $user->fresh()->notification_preferences);
    }

    public function test_profile_settings_update_only_the_signed_in_admin(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('settings.profile.update'), [
                'name' => 'Updated Admin',
                'email' => 'updated@example.com',
            ])
            ->assertRedirect(route('settings.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Admin',
            'email' => 'updated@example.com',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $otherUser->id,
            'name' => $otherUser->name,
            'email' => $otherUser->email,
        ]);
    }

    public function test_password_can_only_be_changed_after_current_password_is_verified(): void
    {
        $user = User::factory()->create([
            'password' => 'old-password',
            'remember_token' => 'old-remember-token',
        ]);

        $this->actingAs($user)
            ->from(route('settings.index'))
            ->patch(route('settings.security.update'), [
                'current_password' => 'incorrect-password',
                'new_password' => 'new-secure-password',
                'new_password_confirmation' => 'new-secure-password',
            ])
            ->assertRedirect(route('settings.index'))
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));

        $this->patch(route('settings.security.update'), [
            'current_password' => 'old-password',
            'new_password' => 'new-secure-password',
            'new_password_confirmation' => 'new-secure-password',
        ])->assertRedirect(route('settings.index'));

        $this->assertTrue(Hash::check('new-secure-password', $user->fresh()->password));
        $this->assertNotSame('old-remember-token', $user->fresh()->remember_token);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_login_page_is_rendered_and_redirects_authenticated_users(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sign in to manage your store');

        $this->actingAs(User::factory()->create())
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_login_page_lists_database_emails_without_exposing_passwords(): void
    {
        User::factory()->create([
            'email' => 'makara@gmail.com',
            'password' => 'private-password',
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Account emails')
            ->assertSee('makara@gmail.com')
            ->assertDontSee('private-password');
    }

    public function test_valid_credentials_authenticate_and_remember_user(): void
    {
        $user = User::factory()->create([
            'password' => 'correct-password',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'correct-password',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $dashboard = $this->get(route('dashboard'));

        $dashboard->assertOk();
        $this->assertStringContainsString(
            'no-store',
            $dashboard->headers->get('Cache-Control')
        );
    }

    public function test_database_seeder_provisions_an_admin_who_can_sign_in(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post(route('login.store'), [
            'email' => 'admin@gmail.com',
            'password' => '88889999',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_invalid_credentials_return_a_clear_error_without_authenticating(): void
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
            ->assertSessionHasErrors([
                'email' => 'The email or password is incorrect.',
            ]);

        $this->assertGuest();
    }

    public function test_logout_invalidates_authentication_and_protects_dashboard_again(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }
}

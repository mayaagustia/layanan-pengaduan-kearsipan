<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_users_do_not_have_login_or_registration_screens(): void
    {
        $this->get('/login')->assertNotFound();
        $this->post('/login')->assertNotFound();
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_admin_login_is_available_without_a_public_user_login(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Masuk panel internal')
            ->assertSee('admin/login')
            ->assertDontSee('Masuk Pengguna');
    }

    public function test_admin_account_authenticates_only_through_the_internal_login(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMINISTRATOR]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_regular_user_cannot_authenticate_through_the_internal_login(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_PUBLIC]);

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

}

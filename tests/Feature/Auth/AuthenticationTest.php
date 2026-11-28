<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $response->assertSessionHas('portal_entry', true);

        $this->get('/dashboard')->assertOk()->assertSee('data-entry-curtain', false);
        $this->get('/dashboard')->assertOk()->assertDontSee('data-entry-curtain', false);
    }

    public function test_login_curtain_keeps_the_requested_module(): void
    {
        $user = User::factory()->create();

        $this->get('/materiais?category=ebd')->assertRedirect('/login');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/materiais?category=ebd');

        $this->get('/materiais?category=ebd')->assertOk()->assertSee('data-entry-curtain', false);
        $this->get('/membros')->assertOk()->assertDontSee('data-entry-curtain', false);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionMissing('portal_entry');
        $this->get('/login')->assertDontSee('data-entry-curtain', false);
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_sign_up_but_never_as_an_admin(): void
    {
        $this->post('/register', [
            'name' => 'Ana', 'email' => 'Ana@Example.com', 'password' => 'long-password', 'password_confirmation' => 'long-password', 'is_admin' => true,
        ])->assertRedirect('/movies');

        $this->assertAuthenticated();
        $this->assertFalse(User::sole()->is_admin);
        $this->assertSame('ana@example.com', User::sole()->email);
    }

    public function test_each_login_accepts_only_its_own_accounts(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/movies');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/');

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/admin/movies');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_pages_are_closed_to_the_wrong_role(): void
    {
        $this->get('/admin/movies')->assertRedirect('/admin/login');
        $this->get('/tickets')->assertRedirect('/login');

        $this->actingAs(User::factory()->create());
        $this->get('/admin/movies')->assertForbidden();
        $this->get('/admin/bookings')->assertForbidden();
        $this->post('/admin/movies/refresh')->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())->get('/tickets')->assertForbidden();
    }

    public function test_links_use_https_behind_a_proxy(): void
    {
        $this->get('/login', ['X-Forwarded-Proto' => 'https'])->assertSee('action="https://', false);
    }

    public function test_only_the_demo_warns_visitors(): void
    {
        $this->get('/register')->assertDontSee('This is a demo');

        $this->app->detectEnvironment(fn () => 'demo');

        $this->get('/register')->assertSee('This is a demo');
    }

    public function test_repeated_wrong_passwords_are_blocked(): void
    {
        $user = User::factory()->create();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_the_seeder_creates_the_test_accounts_once(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame([1, 2], [User::where('is_admin', true)->count(), User::where('is_admin', false)->count()]);
        $this->post('/admin/login', ['email' => 'admin@metflix.test', 'password' => 'metflix123'])->assertRedirect('/admin/movies');
    }

    public function test_the_seeder_never_creates_test_accounts_on_a_live_site(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        (new DatabaseSeeder)->run();

        $this->assertSame(0, User::count());
    }

    public function test_the_command_creates_an_admin(): void
    {
        $this->artisan('metflix:admin')
            ->expectsQuestion('Name', 'Boss')
            ->expectsQuestion('Email', 'boss@example.com')
            ->expectsQuestion('Password, at least 8 characters', 'long-password')
            ->expectsQuestion('Password again', 'long-password')
            ->assertSuccessful();

        $this->assertTrue(User::sole()->is_admin);
        $this->post('/admin/login', ['email' => 'boss@example.com', 'password' => 'long-password'])->assertRedirect('/admin/movies');
    }
}

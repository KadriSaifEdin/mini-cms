<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->withoutVite();
});

it('shows registration and login forms to guests', function () {
    $this->get(route('register'))->assertOk()->assertSee('Créer un compte');
    $this->get(route('login'))->assertOk()->assertSee('Connexion');
});

it('registers an author with a hashed password and signs them in', function () {
    $this->post(route('register.store'), [
        'name' => 'Nouvelle autrice',
        'email' => 'new@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('home'))
        ->assertSessionHas('status', 'Vous êtes connecté.');

    $user = User::where('email', 'new@example.com')->firstOrFail();
    expect(Hash::check('password123', $user->password))->toBeTrue();
    expect($user->role)->toBe('author');
    $this->assertAuthenticatedAs($user);
});

it('rejects invalid credentials with a neutral message', function () {
    $user = User::factory()->create(['email' => 'author@example.com', 'password' => Hash::make('secret123')]);

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'wrongpass'])
        ->assertRedirect()
        ->assertSessionHasErrors(['email' => 'Identifiants incorrects.']);
    $this->assertGuest();
});

it('logs in with valid credentials', function () {
    $user = User::factory()->create(['email' => 'author@example.com', 'password' => Hash::make('secret123')]);

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'secret123'])
        ->assertRedirect(route('home'))
        ->assertSessionHas('status', 'Vous êtes connecté.');
    $this->assertAuthenticatedAs($user);
});

it('sets the remember cookie when remember me is checked', function () {
    $user = User::factory()->create(['email' => 'remember@example.com', 'password' => Hash::make('secret123')]);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'secret123',
        'remember' => '1',
    ]);

    $response->assertRedirect(route('home'));
    expect($user->fresh()->remember_token)->not->toBeNull();
    expect(collect($response->headers->getCookies())->contains(fn ($cookie) => str_starts_with($cookie->getName(), 'remember_web_')))->toBeTrue();
});

it('logs out and invalidates the session', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('logout'))
        ->assertRedirect(route('home'))
        ->assertSessionHas('status', 'Vous êtes déconnecté.');

    $this->assertGuest();
});

<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the login screen for guests', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
    $response->assertSee('Sign in to Task Manager');
});

it('authenticates a user with valid credentials', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('tasks.index'));
    $this->assertAuthenticatedAs($user);
});

it('rejects login with an invalid password', function () {
    $user = User::factory()->create();

    $response = $this->from(route('login'))->post(route('login'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors(['email']);
    $this->assertGuest();
});

it('redirects guests trying to access tasks to the login screen', function () {
    $response = $this->get(route('tasks.index'));

    $response->assertRedirect(route('login'));
});

it('redirects authenticated users away from the login screen', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('login'));

    $response->assertRedirect(route('tasks.index'));
});

it('logs out an authenticated user and invalidates the session', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});

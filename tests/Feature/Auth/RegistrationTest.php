<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the registration screen for guests', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
    $response->assertSee('Create your account');
});

it('registers a new user and redirects to tasks', function () {
    $response = $this->post(route('register'), [
        'name' => 'Alex Kim',
        'email' => 'newuser@taskmanager.app',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('tasks.index'));
    $this->assertAuthenticated();
    $this->assertDatabaseHas(User::class, [
        'name' => 'Alex Kim',
        'email' => 'newuser@taskmanager.app',
    ]);
});

it('rejects registration when required fields are missing', function () {
    $response = $this->from(route('register'))->post(route('register'), []);

    $response->assertRedirect(route('register'));
    $response->assertSessionHasErrors(['name', 'email', 'password']);
    $this->assertGuest();
});

it('rejects registration with a duplicate email address', function () {
    User::factory()->create(['email' => 'taken@taskmanager.app']);

    $response = $this->from(route('register'))->post(route('register'), [
        'name' => 'Duplicate User',
        'email' => 'taken@taskmanager.app',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('register'));
    $response->assertSessionHasErrors(['email']);
    $this->assertGuest();
});

it('rejects registration when passwords do not match', function () {
    $response = $this->from(route('register'))->post(route('register'), [
        'name' => 'Alex Kim',
        'email' => 'alex2@taskmanager.app',
        'password' => 'password123',
        'password_confirmation' => 'different123',
    ]);

    $response->assertRedirect(route('register'));
    $response->assertSessionHasErrors(['password']);
    $this->assertGuest();
});

it('redirects authenticated users away from the registration screen', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('register'));

    $response->assertRedirect(route('tasks.index'));
});

<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the login page can be shown', function () {
    $this->get(route('login'))->assertOk();
});

test('a user can log in with the correct password', function () {
    $user = User::factory()->create();

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('home', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('a user can not log in with a wrong password', function () {
    $user = User::factory()->create();

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('the email address and password are required to log in', function () {
    $this->post(route('login'), [])->assertSessionHasErrors(['email', 'password']);

    $this->assertGuest();
});

test('a user can log out', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

test('a guest is sent to the login page when visiting management', function () {
    $this->get(route('inventory'))->assertRedirect(route('login'));
});

test('after logging in the user is sent to the management page they wanted to visit', function () {
    $user = User::factory()->administrator()->create();

    $this->get(route('inventory'));

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('inventory'));
});

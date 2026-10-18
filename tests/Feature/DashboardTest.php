<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users are redirected from legacy dashboard to app dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertRedirect('/app/dashboard');
});

test('authenticated user with user role can visit app dashboard', function () {
    Role::findOrCreate('user', 'web');

    $user = User::factory()->create();
    $user->assignRole('user');

    $response = $this->actingAs($user)->get(route('app.dashboard'));
    $response->assertOk();
});

<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

test('creator user can login and redirect directly to app dashboard without 404', function () {
    Role::findOrCreate('user', 'web');

    $user = User::where('email', 'creator@replyflow.com')->first();
    if (! $user) {
        $user = User::factory()->create([
            'email' => 'creator@replyflow.com',
            'email_verified_at' => now(),
        ]);
        $user->assignRole('user');
    }

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect('/app/dashboard');

    $appResponse = $this->get('/app/dashboard');
    $appResponse->assertOk();
});

test('admin user can login and redirect directly to admin dashboard', function () {
    Role::findOrCreate('admin', 'web');

    $admin = User::factory()->create([
        'email' => 'admin_test@replyflow.com',
        'email_verified_at' => now(),
    ]);
    $admin->assignRole('admin');

    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $response->assertRedirect('/admin/dashboard');
});

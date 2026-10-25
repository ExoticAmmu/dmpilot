<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Config;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create([
        'owner_id' => $this->user->id,
    ]);
    $this->workspace->users()->attach($this->user, ['role' => 'owner']);
});

test('instagram connect redirects back with error when client id is missing', function () {
    Config::set('services.instagram.client_id', null);
    Config::set('instagram.app_id', null);

    $response = $this->actingAs($this->user)
        ->get(route('app.instagram.connect'));

    $response->assertRedirect(route('app.instagram.index'));
    $response->assertSessionHasErrors(['instagram']);
});

test('instagram connect redirects to instagram oauth when client id is present', function () {
    Config::set('services.instagram.client_id', '1234567890');

    $response = $this->actingAs($this->user)
        ->get(route('app.instagram.connect'));

    $response->assertRedirect();
    $targetUrl = $response->headers->get('Location');

    expect($targetUrl)->toContain('https://www.instagram.com/oauth/authorize')
        ->and($targetUrl)->toContain('client_id=1234567890');
});

test('user can connect a demo sandbox instagram account in their workspace', function () {
    $response = $this->actingAs($this->user)
        ->post(route('app.instagram.connect.demo'), [
            'username' => 'test_fashion_boutique',
        ]);

    $response->assertRedirect(route('app.instagram.index'));
    $response->assertSessionHas('status');

    $this->assertDatabaseHas('instagram_accounts', [
        'workspace_id' => $this->workspace->id,
        'username' => 'test_fashion_boutique',
        'status' => 'connected',
    ]);
});

<?php

use App\Enums\WorkspaceRole;
use App\Models\Setting;
use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceMember;
use App\Services\SettingsService;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    Role::findOrCreate('user', 'web');
});

test('ensure workspace middleware automatically provisions default workspace on first visit', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    expect($user->workspaces()->count())->toBe(0);

    $response = $this->actingAs($user)->get(route('app.dashboard'));

    $response->assertOk();

    // Verify workspace was auto-provisioned
    $user->refresh();
    expect($user->workspaces()->count())->toBe(1);

    $workspace = $user->workspaces()->first();
    expect($workspace->owner_id)->toBe($user->id)
        ->and($user->hasWorkspaceRole($workspace, WorkspaceRole::Owner))->toBeTrue();
});

test('authenticated user can switch active workspace', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $ws1 = Workspace::query()->create(['name' => 'Agency Alpha', 'owner_id' => $user->id]);
    $ws2 = Workspace::query()->create(['name' => 'Agency Beta', 'owner_id' => $user->id]);

    WorkspaceMember::query()->create(['workspace_id' => $ws1->id, 'user_id' => $user->id, 'role' => WorkspaceRole::Owner, 'joined_at' => now()]);
    WorkspaceMember::query()->create(['workspace_id' => $ws2->id, 'user_id' => $user->id, 'role' => WorkspaceRole::Owner, 'joined_at' => now()]);

    $response = $this->actingAs($user)
        ->withSession(['current_workspace_id' => $ws1->id])
        ->post(route('app.workspaces.switch', $ws2));

    $response->assertRedirect();
    $response->assertSessionHas('current_workspace_id', $ws2->id);
});

test('user cannot switch to a workspace they are not a member of', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $otherUser = User::factory()->create();
    $otherWs = Workspace::query()->create(['name' => 'Stranger Workspace', 'owner_id' => $otherUser->id]);

    $response = $this->actingAs($user)->post(route('app.workspaces.switch', $otherWs));

    $response->assertForbidden();
});

test('role gating: user role cannot access operator admin dashboard', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $response = $this->actingAs($user)->get(route('admin.dashboard'));

    $response->assertForbidden();
});

test('role gating: admin role can access operator admin dashboard', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
});

test('settings service caches and encrypts sensitive keys', function () {
    $service = app(SettingsService::class);

    // Test standard setting
    $service->set('site_tagline', 'The AI Instagram Co-Pilot', encrypted: false);
    expect($service->get('site_tagline'))->toBe('The AI Instagram Co-Pilot');

    // Test encrypted setting
    $service->set('meta_client_secret', 'fb_secret_key_998877_alpha', encrypted: true);

    // Service returns decrypted plaintext
    expect($service->get('meta_client_secret'))->toBe('fb_secret_key_998877_alpha');

    // Verify raw DB is encrypted at rest
    $rawRecord = DB::table('settings')->where('key', 'meta_client_secret')->first();
    expect($rawRecord->is_encrypted)->toBe(1)
        ->and($rawRecord->value)->not->toBe('fb_secret_key_998877_alpha');
});

test('create admin artisan command creates superadmin successfully', function () {
    $email = 'admin_'.uniqid().'@dmpilot.test';

    $this->artisan('app:create-admin', [
        '--name' => 'Root Operator',
        '--email' => $email,
        '--password' => 'supersecretpass123',
    ])
        ->expectsOutputToContain('created')
        ->assertSuccessful();

    $admin = User::where('email', $email)->first();

    expect($admin)->not->toBeNull()
        ->and($admin->hasRole('admin'))->toBeTrue()
        ->and($admin->hasRole('user'))->toBeFalse();
});

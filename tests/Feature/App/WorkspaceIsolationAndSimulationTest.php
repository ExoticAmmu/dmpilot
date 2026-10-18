<?php

declare(strict_types=1);

use App\Models\Automation;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Models\TriggerLog;
use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceMember;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::findOrCreate('user', 'web');
    Role::findOrCreate('admin', 'web');
});

test('app dashboard metrics are isolated to the active workspace', function () {
    $userA = User::factory()->create();
    $userA->assignRole('user');
    $workspaceA = Workspace::factory()->create(['owner_id' => $userA->id]);
    WorkspaceMember::create([
        'workspace_id' => $workspaceA->id,
        'user_id' => $userA->id,
        'role' => 'owner',
        'joined_at' => now(),
    ]);

    // Create resources in Workspace A
    $accA = InstagramAccount::factory()->create(['workspace_id' => $workspaceA->id]);
    InstagramContact::factory()->create(['workspace_id' => $workspaceA->id, 'instagram_account_id' => $accA->id]);
    $autoA = Automation::factory()->create([
        'user_id' => $userA->id,
        'instagram_account_id' => $accA->id,
        'name' => 'Price Comment Flow',
        'trigger_type' => 'reel_comment',
        'status' => 'active',
    ]);
    TriggerLog::factory()->create([
        'automation_id' => $autoA->id,
        'instagram_account_id' => $accA->id,
        'status' => 'completed',
    ]);

    // Create resources in an unrelated Workspace B
    $userB = User::factory()->create();
    $workspaceB = Workspace::factory()->create(['owner_id' => $userB->id]);
    $accB1 = InstagramAccount::factory()->create(['workspace_id' => $workspaceB->id]);
    $accB2 = InstagramAccount::factory()->create(['workspace_id' => $workspaceB->id]);
    InstagramContact::factory()->create(['workspace_id' => $workspaceB->id, 'instagram_account_id' => $accB1->id]);
    InstagramContact::factory()->create(['workspace_id' => $workspaceB->id, 'instagram_account_id' => $accB2->id]);

    $this->actingAs($userA)
        ->withSession(['current_workspace_id' => $workspaceA->id])
        ->get(route('app.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('App/Dashboard/Index')
            ->where('stats.instagram_accounts_count', 1)
            ->where('stats.total_contacts_count', 1)
            ->where('stats.active_automations_count', 1)
            ->where('stats.total_messages_sent', 1)
        );
});

test('user can switch to a workspace they are a member of', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $workspace1 = Workspace::factory()->create(['owner_id' => $user->id]);
    $workspace2 = Workspace::factory()->create(['owner_id' => $user->id]);

    $response = $this->actingAs($user)
        ->withSession(['current_workspace_id' => $workspace1->id])
        ->post(route('app.workspaces.switch', $workspace2));

    $response->assertSessionHas('current_workspace_id', $workspace2->id);
});

test('user cannot switch to a workspace they do not belong to', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $otherUser = User::factory()->create();
    $forbiddenWorkspace = Workspace::factory()->create(['owner_id' => $otherUser->id]);

    $response = $this->actingAs($user)
        ->post(route('app.workspaces.switch', $forbiddenWorkspace));

    $response->assertForbidden();
});

test('user can simulate an incoming webhook for their own account', function () {
    Queue::fake();

    $user = User::factory()->create();
    $user->assignRole('user');
    $workspace = Workspace::factory()->create(['owner_id' => $user->id]);
    $account = InstagramAccount::factory()->create([
        'workspace_id' => $workspace->id,
        'ig_user_id' => '17841400012345678',
    ]);

    $response = $this->actingAs($user)
        ->withSession(['current_workspace_id' => $workspace->id])
        ->postJson(route('app.instagram.simulate'), [
            'instagram_account_id' => $account->id,
            'type' => 'message',
            'sender_id' => 'test_sender_123',
            'sender_username' => 'test_fan',
            'text' => 'Hello from simulator test',
        ]);

    $response->assertOk();
    $response->assertJson([
        'success' => true,
    ]);
});

test('user cannot simulate an incoming webhook for an account in another workspace', function () {
    Queue::fake();

    $user = User::factory()->create();
    $user->assignRole('user');
    $workspace = Workspace::factory()->create(['owner_id' => $user->id]);

    $otherUser = User::factory()->create();
    $otherWorkspace = Workspace::factory()->create(['owner_id' => $otherUser->id]);
    $foreignAccount = InstagramAccount::factory()->create([
        'workspace_id' => $otherWorkspace->id,
    ]);

    $response = $this->actingAs($user)
        ->withSession(['current_workspace_id' => $workspace->id])
        ->postJson(route('app.instagram.simulate'), [
            'instagram_account_id' => $foreignAccount->id,
            'type' => 'message',
            'text' => 'Attempting unauthorized simulation',
        ]);

    $response->assertForbidden();
});

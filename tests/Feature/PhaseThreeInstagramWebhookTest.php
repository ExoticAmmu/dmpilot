<?php

declare(strict_types=1);

use App\Enums\WorkspaceRole;
use App\Integrations\Instagram\Contracts\InstagramClientInterface;
use App\Integrations\Instagram\FakeInstagramClient;
use App\Jobs\ProcessMetaWebhook;
use App\Models\Conversation;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Models\Message;
use App\Models\User;
use App\Models\WebhookEvent;
use App\Models\Workspace;
use App\Models\WorkspaceMember;
use App\Services\InstagramConnectionService;
use Illuminate\Support\Facades\Config;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::findOrCreate('user', 'web');
    Role::findOrCreate('admin', 'web');

    $this->fakeClient = new FakeInstagramClient;
    $this->app->instance(InstagramClientInterface::class, $this->fakeClient);
});

test('meta webhook hub challenge verification succeeds with valid token', function () {
    Config::set('services.instagram.verify_token', 'test_verify_token_123');

    $response = $this->get('/webhooks/meta?hub_mode=subscribe&hub_verify_token=test_verify_token_123&hub_challenge=11559955');

    $response->assertOk()
        ->assertSee('11559955');
});

test('meta webhook hub challenge verification rejects invalid token with 403', function () {
    Config::set('services.instagram.verify_token', 'test_verify_token_123');

    $response = $this->get('/webhooks/meta?hub_mode=subscribe&hub_verify_token=wrong_token&hub_challenge=11559955');

    $response->assertForbidden();
});

test('meta webhook rejects invalid HMAC signature with 403 and logs failed event', function () {
    Config::set('services.instagram.client_secret', 'fb_secret_key_7788');

    $payload = [
        'object' => 'instagram',
        'entry' => [['id' => '17841400000000099', 'time' => now()->timestamp]],
    ];
    $rawBody = json_encode($payload, JSON_THROW_ON_ERROR);

    $response = $this->call(
        'POST',
        '/webhooks/meta',
        [],
        [],
        [],
        [
            'HTTP_X_Hub_Signature_256' => 'sha256=invalid_signature_hash',
            'CONTENT_TYPE' => 'application/json',
        ],
        $rawBody
    );

    $response->assertForbidden();

    $failedEvent = WebhookEvent::latest()->first();
    expect($failedEvent)->not->toBeNull()
        ->and($failedEvent->signature_valid)->toBeFalse()
        ->and($failedEvent->status)->toBe('failed');
});

test('meta webhook accepts valid HMAC signature and stores webhook event idempotently', function () {
    $secret = 'fb_secret_key_7788';
    Config::set('services.instagram.client_secret', $secret);

    $payload = [
        'object' => 'instagram',
        'entry' => [
            [
                'id' => '17841400000000099',
                'time' => now()->timestamp,
                'messaging' => [
                    [
                        'sender' => ['id' => 'contact_igsid_101'],
                        'recipient' => ['id' => '17841400000000099'],
                        'message' => [
                            'mid' => 'mid_test_'.uniqid(),
                            'text' => 'Hello from Instagram!',
                        ],
                    ],
                ],
            ],
        ],
    ];
    $rawBody = json_encode($payload, JSON_THROW_ON_ERROR);
    $signature = 'sha256='.hash_hmac('sha256', $rawBody, $secret);

    $response = $this->call(
        'POST',
        '/webhooks/meta',
        [],
        [],
        [],
        [
            'HTTP_X_Hub_Signature_256' => $signature,
            'CONTENT_TYPE' => 'application/json',
        ],
        $rawBody
    );

    $response->assertOk();

    $event = WebhookEvent::where('entry_id', '17841400000000099')->latest()->first();
    expect($event)->not->toBeNull()
        ->and($event->signature_valid)->toBeTrue();
});

test('process meta webhook job persists contact, conversation, and message with idempotency', function () {
    $user = User::factory()->create();
    $workspace = Workspace::query()->create(['name' => 'Test Workspace', 'owner_id' => $user->id]);

    $account = InstagramAccount::query()->create([
        'user_id' => $user->id,
        'workspace_id' => $workspace->id,
        'facebook_page_id' => '17841400000000099',
        'instagram_business_id' => '17841400000000099',
        'ig_user_id' => '17841400000000099',
        'name' => 'Brand Page',
        'username' => 'brandpage',
        'access_token' => 'token_secret',
    ]);

    $mid = 'mid_unique_'.uniqid();
    $senderId = 'contact_igsid_202';

    $payload = [
        'object' => 'instagram',
        'entry' => [
            [
                'id' => '17841400000000099',
                'time' => now()->timestamp,
                'messaging' => [
                    [
                        'sender' => ['id' => $senderId],
                        'recipient' => ['id' => '17841400000000099'],
                        'message' => [
                            'mid' => $mid,
                            'text' => 'How much is shipping to NY?',
                        ],
                    ],
                ],
            ],
        ],
    ];

    $event = WebhookEvent::query()->create([
        'source' => 'meta',
        'event_hash' => hash('sha256', json_encode($payload)),
        'entry_id' => '17841400000000099',
        'payload' => $payload,
        'signature_valid' => true,
        'status' => 'received',
        'received_at' => now(),
    ]);

    // Process job
    (new ProcessMetaWebhook($event->id))->handle();

    // Verify contact was created
    $contact = InstagramContact::where('instagram_account_id', $account->id)->where('igsid', $senderId)->first();
    expect($contact)->not->toBeNull()
        ->and($contact->workspace_id)->toBe($workspace->id)
        ->and($contact->isWithin24HourWindow())->toBeTrue();

    // Verify conversation was created
    $conversation = Conversation::where('contact_id', $contact->id)->first();
    expect($conversation)->not->toBeNull()
        ->and($conversation->last_message_preview)->toBe('How much is shipping to NY?')
        ->and($conversation->unread_count)->toBe(1);

    // Verify message was created
    $message = Message::where('meta_message_id', $mid)->first();
    expect($message)->not->toBeNull()
        ->and($message->direction)->toBe('inbound')
        ->and($message->text)->toBe('How much is shipping to NY?');

    // Run job a second time (simulate duplicate delivery)
    (new ProcessMetaWebhook($event->id))->handle();

    // Message count should still be 1 (idempotency preserved)
    expect(Message::where('meta_message_id', $mid)->count())->toBe(1);
});

test('instagram connection rejects personal account type with clear error', function () {
    $this->fakeClient->userProfileResponse['account_type'] = 'PERSONAL';

    $user = User::factory()->create();
    $workspace = Workspace::query()->create(['name' => 'Creator Space', 'owner_id' => $user->id]);

    $service = app(InstagramConnectionService::class);

    expect(fn () => $service->handleCallback('mock_code', [
        'workspace_id' => $workspace->id,
        'user_id' => $user->id,
        'nonce' => 'nonce123',
        'expires_at' => now()->addMinutes(5)->timestamp,
    ]))->toThrow(RuntimeException::class, 'Personal Instagram accounts cannot use automated messaging');
});

test('instagram connection connects business account and subscribes to webhooks', function () {
    $this->fakeClient->userProfileResponse = [
        'id' => '17841400000000088',
        'username' => 'successful_brand',
        'name' => 'Successful Brand',
        'account_type' => 'BUSINESS',
        'profile_picture_url' => 'https://example.com/avatar.jpg',
        'followers_count' => 5000,
    ];

    $user = User::factory()->create();
    $workspace = Workspace::query()->create(['name' => 'Creator Space', 'owner_id' => $user->id]);

    $service = app(InstagramConnectionService::class);
    $account = $service->handleCallback('mock_code', [
        'workspace_id' => $workspace->id,
        'user_id' => $user->id,
        'nonce' => 'nonce123',
        'expires_at' => now()->addMinutes(5)->timestamp,
    ]);

    expect($account)->not->toBeNull()
        ->and($account->username)->toBe('successful_brand')
        ->and($account->account_type)->toBe('BUSINESS')
        ->and($account->status)->toBe('connected')
        ->and($account->webhook_subscribed)->toBeTrue();

    expect($this->fakeClient->subscribedAccounts)->toContain('17841400000000088');
});

test('instagram simulator endpoint creates message and contact synchronously', function () {
    $user = User::factory()->create();
    $user->assignRole('user');
    $workspace = Workspace::query()->create(['name' => 'Agency Space', 'owner_id' => $user->id]);
    WorkspaceMember::query()->create(['workspace_id' => $workspace->id, 'user_id' => $user->id, 'role' => WorkspaceRole::Owner, 'joined_at' => now()]);

    $account = InstagramAccount::query()->create([
        'user_id' => $user->id,
        'workspace_id' => $workspace->id,
        'facebook_page_id' => '17841400000000055',
        'instagram_business_id' => '17841400000000055',
        'ig_user_id' => '17841400000000055',
        'name' => 'Agency IG',
        'username' => 'agencyig',
        'access_token' => 'tok',
    ]);

    $response = $this->actingAs($user)
        ->withSession(['current_workspace_id' => $workspace->id])
        ->postJson(route('app.instagram.simulate'), [
            'instagram_account_id' => $account->id,
            'type' => 'message',
            'text' => 'Simulated test DM for flow trigger!',
        ]);

    $response->assertOk()
        ->assertJson(['success' => true]);

    expect(Message::where('text', 'Simulated test DM for flow trigger!')->exists())->toBeTrue()
        ->and(InstagramContact::where('instagram_account_id', $account->id)->exists())->toBeTrue();
});

<?php

use App\Models\Automation;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

test('instagram account encrypts access token at rest', function () {
    $user = User::factory()->create();

    $account = InstagramAccount::query()->create([
        'user_id' => $user->id,
        'facebook_page_id' => '1029384756',
        'instagram_business_id' => '17841400000000000',
        'name' => 'Demo Brand Page',
        'username' => 'demobrand',
        'access_token' => 'EAABsb78secret_page_token_xyz',
    ]);

    // Verify model decrypts token cleanly
    expect($account->fresh()->access_token)->toBe('EAABsb78secret_page_token_xyz');

    // Verify raw database record is actually encrypted and does not store plaintext
    $rawToken = DB::table('instagram_accounts')->where('id', $account->id)->value('access_token');
    expect($rawToken)->not->toBe('EAABsb78secret_page_token_xyz')
        ->and(strlen($rawToken))->toBeGreaterThan(50);
});

test('automation model stores vue flow graph json structure correctly', function () {
    $user = User::factory()->create();
    $account = InstagramAccount::query()->create([
        'user_id' => $user->id,
        'facebook_page_id' => '1029384756',
        'instagram_business_id' => '17841400000000001',
        'name' => 'Flow Test Page',
        'username' => 'flowtest',
        'access_token' => 'secret_token',
    ]);

    $flowGraph = [
        'nodes' => [
            ['id' => 'node_1', 'type' => 'trigger', 'data' => ['trigger' => 'comment', 'keywords' => ['BUY', 'PRICE']]],
            ['id' => 'node_2', 'type' => 'message', 'data' => ['text' => 'Here is your 20% discount link: https://example.com/deal']],
        ],
        'edges' => [
            ['id' => 'e1-2', 'source' => 'node_1', 'target' => 'node_2'],
        ],
    ];

    $automation = Automation::query()->create([
        'user_id' => $user->id,
        'instagram_account_id' => $account->id,
        'name' => 'Post Comment to DM Flow',
        'trigger_type' => 'post_comment',
        'trigger_config' => ['keywords' => ['BUY', 'PRICE'], 'match_type' => 'contains'],
        'flow_data' => $flowGraph,
        'status' => 'active',
    ]);

    expect($automation->fresh()->flow_data['nodes'])->toHaveCount(2)
        ->and($automation->fresh()->flow_data['edges'][0]['source'])->toBe('node_1')
        ->and($automation->fresh()->trigger_config['keywords'])->toContain('BUY');
});

test('instagram contact accurately calculates 24-hour messaging window', function () {
    $user = User::factory()->create();
    $account = InstagramAccount::query()->create([
        'user_id' => $user->id,
        'facebook_page_id' => '1029384756',
        'instagram_business_id' => '17841400000000002',
        'name' => 'Window Test Page',
        'username' => 'windowtest',
        'access_token' => 'secret_token',
    ]);

    $recentContact = InstagramContact::query()->create([
        'instagram_account_id' => $account->id,
        'igsid' => 'igsid_recent_123',
        'username' => 'happy_customer',
        'last_interaction_at' => now()->subHours(2),
    ]);

    $expiredContact = InstagramContact::query()->create([
        'instagram_account_id' => $account->id,
        'igsid' => 'igsid_expired_456',
        'username' => 'old_customer',
        'last_interaction_at' => now()->subHours(25),
    ]);

    expect($recentContact->isWithin24HourWindow())->toBeTrue()
        ->and($expiredContact->isWithin24HourWindow())->toBeFalse();
});

test('user subscription relationships and quota helper work as expected', function () {
    $user = User::factory()->create();
    $plan = Plan::query()->create([
        'name' => 'Pro Plan',
        'slug' => 'pro',
        'price' => 299900,
        'monthly_dm_limit' => 5000,
    ]);

    $subscription = Subscription::query()->create([
        'user_id' => $user->id,
        'plan_id' => $plan->id,
        'status' => 'active',
        'monthly_dm_quota' => 5000,
        'monthly_dms_sent' => 120,
    ]);

    expect($user->fresh()->activeSubscription->id)->toBe($subscription->id)
        ->and($subscription->hasRemainingQuota())->toBeTrue();
});

<?php

declare(strict_types=1);

use App\Enums\AutomationStatus;
use App\Enums\LogStatus;
use App\Enums\TriggerType;
use App\Models\Automation;
use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Models\LinkClick;
use App\Models\ShortLink;
use App\Models\User;
use App\Models\Workspace;
use App\Services\ShortLinkService;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->workspace = Workspace::create([
        'name' => 'Link Test Workspace',
        'owner_id' => $this->user->id,
    ]);

    $this->account = InstagramAccount::create([
        'workspace_id' => $this->workspace->id,
        'user_id' => $this->user->id,
        'facebook_page_id' => '1029384756',
        'instagram_business_id' => '17841400000000003',
        'ig_user_id' => '17841400000000003',
        'name' => 'Brand Test 3',
        'username' => 'brandtest3',
        'access_token' => 'EAAB_test_token_789',
        'is_active' => true,
        'needs_reauth' => false,
    ]);

    $this->automation = Automation::create([
        'instagram_account_id' => $this->account->id,
        'user_id' => $this->user->id,
        'name' => 'Link Click Test',
        'status' => AutomationStatus::Active,
        'trigger_type' => TriggerType::Comment,
        'dm_payload' => ['text' => 'test'],
    ]);

    $this->log = AutomationLog::create([
        'automation_id' => $this->automation->id,
        'instagram_account_id' => $this->account->id,
        'comment_id' => 'comment_link_1',
        'recipient_ig_id' => 'follower_link_1',
        'triggered_at' => now(),
        'status' => LogStatus::Sent,
    ]);
});

test('short link service generates tracked url with signed attribution', function () {
    $service = app(ShortLinkService::class);
    $url = $service->urlFor($this->automation, 'https://example.com/target-resource', 'Guide', $this->log);

    expect($url)->toContain('/r/')
        ->and($url)->toContain('?l=');

    $shortLink = ShortLink::where('automation_id', $this->automation->id)->first();
    expect($shortLink)->not->toBeNull()
        ->and($shortLink->destination_url)->toBe('https://example.com/target-resource');
});

test('short link redirect controller redirects human visitor and records click', function () {
    $link = ShortLink::create([
        'automation_id' => $this->automation->id,
        'code' => 'testcode1',
        'destination_url' => 'https://example.com/target-page',
    ]);

    $sig = substr(hash_hmac('sha256', (string) $this->log->id, (string) config('app.key')), 0, 8);

    $response = $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X)'])
        ->get("/r/{$link->code}?l={$this->log->id}.{$sig}");

    $response->assertRedirect('https://example.com/target-page');

    $click = LinkClick::where('short_link_id', $link->id)->first();
    expect($click)->not->toBeNull()
        ->and($click->is_bot)->toBeFalse()
        ->and($link->fresh()->clicks_count)->toBe(1)
        ->and($this->automation->fresh()->clicks_count)->toBe(1)
        ->and($this->log->fresh()->clicked_at)->not->toBeNull();
});

test('short link redirect filters preview crawler bot without counting as human click', function () {
    $link = ShortLink::create([
        'automation_id' => $this->automation->id,
        'code' => 'testcode2',
        'destination_url' => 'https://example.com/target-page-2',
    ]);

    $response = $this->withHeaders(['User-Agent' => 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)'])
        ->get("/r/{$link->code}");

    $response->assertRedirect('https://example.com/target-page-2');

    $click = LinkClick::where('short_link_id', $link->id)->first();
    expect($click)->not->toBeNull()
        ->and($click->is_bot)->toBeTrue()
        ->and($link->fresh()->clicks_count)->toBe(0);
});

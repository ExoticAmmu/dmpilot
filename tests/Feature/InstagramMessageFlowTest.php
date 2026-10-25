<?php

declare(strict_types=1);

use App\Enums\AutomationStatus;
use App\Enums\MatchType;
use App\Enums\MediaScope;
use App\Enums\TriggerType;
use App\Jobs\ProcessInstagramMessageJob;
use App\Models\Automation;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Models\Lead;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->workspace = Workspace::create([
        'name' => 'Message Test Workspace',
        'owner_id' => $this->user->id,
        'monthly_dm_limit' => 100,
        'dms_sent_this_month' => 0,
    ]);

    $this->account = InstagramAccount::create([
        'workspace_id' => $this->workspace->id,
        'user_id' => $this->user->id,
        'facebook_page_id' => '1029384756',
        'instagram_business_id' => '17841400000000002',
        'ig_user_id' => '17841400000000002',
        'name' => 'Brand Test 2',
        'username' => 'brandtest2',
        'access_token' => 'EAAB_test_token_456',
        'is_active' => true,
        'needs_reauth' => false,
    ]);
});

test('inbound STOP keyword opts out follower from all future automations', function () {
    $event = [
        'sender' => ['id' => 'contact_optout_1'],
        'message' => [
            'mid' => 'mid_stop_123',
            'text' => 'STOP',
        ],
    ];

    ProcessInstagramMessageJob::dispatchSync($this->account->ig_user_id, $event, now()->timestamp);

    $contact = InstagramContact::where('igsid', 'contact_optout_1')->first();
    expect($contact)->not->toBeNull()
        ->and($contact->opted_out)->toBeTrue()
        ->and($contact->opted_out_at)->not->toBeNull();
});

test('flow engine handles email answer and creates Lead record', function () {
    Http::fake([
        'graph.instagram.com/*' => Http::response(['message_id' => 'mid_dm_789'], 200),
    ]);

    $automation = Automation::create([
        'instagram_account_id' => $this->account->id,
        'user_id' => $this->user->id,
        'name' => 'Email Lead Capture Flow',
        'status' => AutomationStatus::Active,
        'trigger_type' => TriggerType::DmKeyword,
        'media_scope' => MediaScope::All,
        'match_type' => MatchType::Contains,
        'keywords' => ['EBOOK'],
        'collect_email' => true,
        'dm_payload' => [
            'text' => 'Here is your ebook link!',
            'buttons' => [['title' => 'Download', 'url' => 'https://example.com/ebook']],
        ],
    ]);

    $contact = InstagramContact::create([
        'workspace_id' => $this->workspace->id,
        'instagram_account_id' => $this->account->id,
        'igsid' => 'contact_lead_1',
        'username' => 'leaduser',
        'last_interaction_at' => now(),
        'awaiting' => 'email',
        'awaiting_automation_id' => $automation->id,
        'awaiting_expires_at' => now()->addHours(24),
    ]);

    $event = [
        'sender' => ['id' => 'contact_lead_1'],
        'message' => [
            'mid' => 'mid_email_response',
            'text' => 'john.doe@example.com',
        ],
    ];

    ProcessInstagramMessageJob::dispatchSync($this->account->ig_user_id, $event, now()->timestamp);

    $lead = Lead::where('contact_id', $contact->id)->where('automation_id', $automation->id)->first();
    expect($lead)->not->toBeNull()
        ->and($lead->email)->toBe('john.doe@example.com')
        ->and($lead->consented_at)->not->toBeNull()
        ->and($contact->fresh()->awaiting)->toBeNull();
});

<?php

declare(strict_types=1);

use App\Enums\AutomationStatus;
use App\Enums\LogStatus;
use App\Enums\MatchType;
use App\Enums\MediaScope;
use App\Enums\TriggerType;
use App\Jobs\ProcessInstagramCommentJob;
use App\Jobs\SendPrivateReplyJob;
use App\Models\Automation;
use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->workspace = Workspace::create([
        'name' => 'Test Workspace',
        'owner_id' => $this->user->id,
        'plan' => 'free',
        'monthly_dm_limit' => 10,
        'dms_sent_this_month' => 0,
    ]);

    $this->account = InstagramAccount::create([
        'workspace_id' => $this->workspace->id,
        'user_id' => $this->user->id,
        'facebook_page_id' => '1029384756',
        'instagram_business_id' => '17841400000000001',
        'ig_user_id' => '17841400000000001',
        'name' => 'Brand Test',
        'username' => 'brandtest',
        'access_token' => 'EAAB_test_token_123',
        'is_active' => true,
        'needs_reauth' => false,
    ]);

    $this->automation = Automation::create([
        'instagram_account_id' => $this->account->id,
        'user_id' => $this->user->id,
        'name' => 'Comment to DM Guide',
        'status' => AutomationStatus::Active,
        'priority' => 10,
        'trigger_type' => TriggerType::Comment,
        'media_scope' => MediaScope::All,
        'match_type' => MatchType::Contains,
        'whole_word' => true,
        'keywords' => ['GUIDE', 'PLAYBOOK'],
        'allow_repeat' => false,
        'reply_to_comment' => true,
        'comment_reply_variations' => ['Check your DMs! 🎁', 'Sent the link over ✨'],
        'dm_payload' => [
            'text' => 'Here is the guide you asked for!',
            'buttons' => [
                ['title' => 'Download Guide', 'url' => 'https://example.com/guide'],
            ],
            'quick_replies' => [],
        ],
    ]);
});

test('comment job matches keyword and schedules SendPrivateReplyJob', function () {
    Queue::fake([SendPrivateReplyJob::class]);

    $commentData = [
        'id' => 'comment_1001',
        'media' => ['id' => 'media_777'],
        'text' => 'Can you please send me the GUIDE? 🔥',
        'from' => ['id' => 'follower_555', 'username' => 'follower_jane'],
    ];

    ProcessInstagramCommentJob::dispatchSync($this->account->ig_user_id, $commentData, now()->timestamp);

    $log = AutomationLog::where('comment_id', 'comment_1001')->first();
    expect($log)->not->toBeNull()
        ->and($log->status)->toBe(LogStatus::Scheduled)
        ->and($log->recipient_ig_id)->toBe('follower_555');

    Queue::assertPushed(SendPrivateReplyJob::class, function ($job) use ($log) {
        return $job->logId === $log->id;
    });
});

test('per-user deduplication skips second comment when allow_repeat is false', function () {
    Queue::fake([SendPrivateReplyJob::class]);

    $comment1 = [
        'id' => 'comment_2001',
        'media' => ['id' => 'media_777'],
        'text' => 'GUIDE please',
        'from' => ['id' => 'follower_repeat', 'username' => 'repeater'],
    ];

    ProcessInstagramCommentJob::dispatchSync($this->account->ig_user_id, $comment1, now()->timestamp);

    $comment2 = [
        'id' => 'comment_2002',
        'media' => ['id' => 'media_777'],
        'text' => 'Send GUIDE again!',
        'from' => ['id' => 'follower_repeat', 'username' => 'repeater'],
    ];

    ProcessInstagramCommentJob::dispatchSync($this->account->ig_user_id, $comment2, now()->timestamp);

    $log2 = AutomationLog::where('comment_id', 'comment_2002')->first();
    expect($log2)->not->toBeNull()
        ->and($log2->status)->toBe(LogStatus::Skipped)
        ->and($log2->skip_reason)->toBe('duplicate_user');
});

test('SendPrivateReplyJob delivers DM successfully and reserves plan quota', function () {
    Http::fake([
        'graph.instagram.com/*' => Http::response(['message_id' => 'mid_outbound_123'], 200),
    ]);

    $log = AutomationLog::create([
        'automation_id' => $this->automation->id,
        'instagram_account_id' => $this->account->id,
        'comment_id' => 'comment_3001',
        'recipient_ig_id' => 'follower_3001',
        'triggered_at' => now(),
        'status' => LogStatus::Scheduled,
    ]);

    dispatch_sync(new SendPrivateReplyJob($log->id));

    $freshLog = $log->fresh();
    expect($freshLog->status)->toBe(LogStatus::Sent)
        ->and($freshLog->dm_sent)->toBeTrue()
        ->and($freshLog->meta_message_id)->toBe('mid_outbound_123')
        ->and($freshLog->quota_reserved)->toBeTrue()
        ->and($this->workspace->fresh()->dms_sent_this_month)->toBe(1);
});

test('SendPrivateReplyJob marks account needs_reauth and refunds quota when token is expired (code 190)', function () {
    Http::fake([
        'graph.instagram.com/*' => Http::response([
            'error' => [
                'message' => 'Error validating access token: Session has expired.',
                'type' => 'OAuthException',
                'code' => 190,
                'fbtrace_id' => 'FAKETRACE123',
            ],
        ], 400),
    ]);

    $log = AutomationLog::create([
        'automation_id' => $this->automation->id,
        'instagram_account_id' => $this->account->id,
        'comment_id' => 'comment_4001',
        'recipient_ig_id' => 'follower_4001',
        'triggered_at' => now(),
        'status' => LogStatus::Scheduled,
    ]);

    try {
        dispatch_sync(new SendPrivateReplyJob($log->id));
    } catch (Throwable $e) {
        // Job fails cleanly
    }

    $freshLog = $log->fresh();
    $freshAccount = $this->account->fresh();

    expect($freshLog->status)->toBe(LogStatus::Failed)
        ->and($freshLog->error_code)->toBe('190')
        ->and($freshAccount->needs_reauth)->toBeTrue()
        ->and($this->workspace->fresh()->dms_sent_this_month)->toBe(0);
});

test('SendPrivateReplyJob skips when monthly quota is exhausted', function () {
    $this->workspace->update([
        'monthly_dm_limit' => 5,
        'dms_sent_this_month' => 5,
    ]);

    $log = AutomationLog::create([
        'automation_id' => $this->automation->id,
        'instagram_account_id' => $this->account->id,
        'comment_id' => 'comment_5001',
        'recipient_ig_id' => 'follower_5001',
        'triggered_at' => now(),
        'status' => LogStatus::Scheduled,
    ]);

    dispatch_sync(new SendPrivateReplyJob($log->id));

    $freshLog = $log->fresh();
    expect($freshLog->status)->toBe(LogStatus::Skipped)
        ->and($freshLog->skip_reason)->toBe('quota_exceeded');
});

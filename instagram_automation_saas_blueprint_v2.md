# Instagram Automation SaaS (ManyChat / QuickDM Clone): Laravel Architecture & Technical Blueprint (v2)

Multi-tenant Instagram automation SaaS (Comment-to-DM, Story Reply, Story Mention, DM keywords, Lead Capture) built on **Laravel 11/12**, **Redis + Horizon**, and the **Instagram API with Instagram Login** (Meta Graph API).

> **How to read this document**
> Items marked **`VERIFY`** are Meta API details (limits, error codes, template support) that change over time or that I could not confirm against the live docs while writing. Test each one in a Meta *tester account* before building UI around it. Everything that depends on a limit is read from `config/instagram.php`, so a Meta change never needs a code change.

---

## 0. What changed from v1

| # | v1 problem | v2 fix |
|---|---|---|
| 1 | `release(25)` + `$tries = 5` killed viral jobs after about 2 minutes | Slot-based scheduling at ingestion (`SendSlotAllocator`), `tries = 0` + `maxExceptions` + `retryUntil` |
| 2 | Public reply posted before DM, duplicated on retry | Two jobs. DM first, then public reply with a random delay, guarded by `comment_replied` |
| 3 | Whole DM text placed in generic-template `title` (80 char cap) | `button` template (text up to 640 chars); quick replies and buttons are separate steps |
| 4 | Every error retried (bad token, deleted comment, already replied) | `MetaApiException` classified into Token / Permission / RateLimit / Permanent / Transient |
| 5 | Non-atomic `tooManyAttempts` + `hit`; DM and comment limits shared one bucket | Atomic Lua slot allocator, separate buckets, limits in config |
| 6 | `Str::contains` matched "unlink" / "blink"; broke on accents and Hindi | Unicode-aware normalizer + word-boundary matcher (keeps combining marks) |
| 7 | Undefined priority when several automations match | `priority` column, then specificity (specific > next_post > all) |
| 8 | `canSendDm()`, `ProcessInstagramMessageJob`, `instagram_contacts`, `next_post` resolver were referenced but missing | All implemented below |
| 9 | No OAuth `state`, no webhook subscription call, no deauth/deletion endpoints | Added |
| 10 | Token refresh described two different ways | One policy: daily job, refresh when older than 24 h and expiring within 15 days |
| 11 | One user commenting "LINK" 10 times got 10 DMs | `allow_repeat` / cooldown per user + automation |
| 12 | Hard-coded Graph version, no HTTP timeouts | `config('instagram.graph_version')`, 10 s timeout, error mapping |

---

## 1. Scope

**In scope (v1 launch):** Comment-to-DM, rotating public replies, DM composer (text, link buttons, quick replies), story reply and story mention triggers, DM keyword triggers, follow gate, email capture, click tracking, plans and quotas, onboarding via Instagram Login.

**Later:** visual flow builder, AI intent matching, agency workspaces with roles, live-comment triggers.

**Non-goals:** personal-account support (the API does not allow it), scraping, mass cold DMs (Meta only allows replies to user-initiated interactions).

---

## 2. End-to-End Workflow

Meta expects a fast `200`. The controller only verifies the signature, de-duplicates, enqueues, and returns. All Graph calls happen in queued jobs.

```
[Follower] comments "LINK" on Reel
    │
    ▼
[Meta] POST /api/webhooks/instagram  (X-Hub-Signature-256)
    │
    ▼
[VerifyMetaSignature middleware] ─► [WebhookController]  ─► Redis dedupe lock ─► dispatch ─► 200 OK
                                                                                  │
                                                                                  ▼
                                        queue: instagram-webhooks  ProcessInstagramCommentJob
                                          • find account, load cached automations
                                          • match keyword (priority, specificity)
                                          • dedupe per user, create AutomationLog (unique per comment)
                                          • allocate next send slot  → delay = slot − now
                                          • if delay would exceed 7-day window → skip
                                                                                  │ dispatch->delay()
                                                                                  ▼
                                        queue: instagram-outbound  SendPrivateReplyJob
                                          • reserve plan quota (atomic)
                                          • POST /{ig-id}/messages  recipient.comment_id
                                          • classify Meta errors
                                          • on success → SendPublicReplyJob (delay 10–90 s)
                                                                                  │
                                                                                  ▼
                                        queue: instagram-outbound  SendPublicReplyJob
                                          • POST /{comment-id}/replies  (rotating text)
```

**Conversation steps after the first DM** (24-hour window, `ProcessInstagramMessageJob` + `FlowEngine`):

```
Quick reply tapped ("I've followed ✅")  ─► check is_user_follow_business ─► not following? nudge + retry (max 3)
                                                                         └► following? ─► collect_email? ─► ask for email
User replies with email ─► validate ─► store Lead ─► send final DM (link button, tracked short link)
```

---

## 3. Meta API Facts, Limits and Verification Checklist

| Topic | What the blueprint assumes | Status |
|---|---|---|
| Account type | Instagram Professional (Business or Creator) only | Known |
| Auth | Instagram API with Instagram Login (no Facebook Page needed) | Known |
| Private Reply window | One private reply per comment, within 7 days of the comment | Known |
| Messaging window | 24 h after the user's last message or quick-reply tap | Known |
| Webhook response | Respond fast with `200`; Meta retries failed deliveries | Known |
| **Private Reply rate limit** | Configurable. v1 said 200/h. I recall Meta documenting about 750 calls/h for Private Replies per account | **VERIFY**, then set `IG_PRIVATE_REPLIES_PER_HOUR` |
| **Comment reply limit** | Configurable (separate bucket) | **VERIFY** |
| **Send API throughput** (text vs media per second) | Not a bottleneck at these rates | **VERIFY** |
| **Templates in the first private reply** | Button template with up to 3 `web_url` buttons works | **VERIFY** in tester account |
| **Quick replies together with template** | Assumed NOT allowed in one message, so the UI makes them separate steps | **VERIFY** (flag `IG_TEMPLATES_WITH_QUICK_REPLIES`) |
| Button template limits | text ≤ 640 chars, ≤ 3 buttons, button title ≤ 20 chars | **VERIFY** |
| Generic template limits | title ≤ 80 chars, subtitle ≤ 80 chars | **VERIFY** |
| Plain text DM limit | about 1000 bytes | **VERIFY** |
| Follow check | `GET /{igsid}?fields=is_user_follow_business` | **VERIFY** field availability and permissions |
| Error codes | 190 token, 4/17/32/613 rate limit, 10 and 200-299 permission | **VERIFY** and extend from real logs |
| Webhook `entry.id` vs `/me` ids | `/me` may return both `id` and `user_id`; webhooks use the professional account id | **VERIFY**. Store both (`ig_user_id`, `ig_scoped_id`) and match either |
| Webhook signing secret | Instagram product App Secret (can differ from main Meta app secret) | **VERIFY** |
| Bearer token on graph.instagram.com | `Authorization: Bearer` accepted | **VERIFY** (fallback: `access_token` query param, but keep it out of logs) |
| Human Agent tag | Extends reply window to 7 days for human support flows | Optional, **VERIFY** eligibility |
| Story reply payload | `messaging[].message.reply_to.story` present | **VERIFY** |
| Story mention payload | attachment `type: story_mention` | **VERIFY** |
| Live comments | Separate `live_comments` webhook field; private reply only while live | Phase 3 |
| Graph version | Set to the current version in Meta's changelog; old versions are retired about 2 years after release | Config |

**Verification protocol:** create a tester Instagram account, add it as an Instagram Tester, run each row once, and record the result in `docs/meta-verification.md` with date and response body.

---

## 4. Feature Roadmap with Acceptance Criteria

### Phase 1: MVP
| Feature | Acceptance criteria |
|---|---|
| Comment-to-DM | Matching comment → exactly one DM within the slot delay; never a second private reply to the same comment |
| Match modes | `exact`, `contains` (whole-word by default), `any`; works for accents and Hindi; emoji and punctuation ignored |
| Rotating public replies | 3 to 5 variants, random pick, posted only after the DM succeeded, 10 to 90 s delay |
| DM composer | Text + up to 3 link buttons (button template) **or** text + quick replies. Live preview in the dashboard |
| Story reply / mention triggers | Triggers on story reply (optionally keyword) and on `@mention` in a story |
| DM keyword triggers | Keyword in an inbound DM starts an automation (24 h window) |
| Per-user dedupe | A user triggers an automation once unless `allow_repeat` is on (optional cooldown hours) |
| Plan quotas | Atomic reservation, never exceeds `monthly_dm_limit`; monthly reset job |
| Account health | Token expiry, `needs_reauth`, and last error visible in the UI; email on reauth needed |

### Phase 2: Growth
- Follow gate with `is_user_follow_business` check, retry limit, nudge message.
- Email capture in DM, validation, consent line, Lead CRM, CSV export, webhook sync (Mailchimp, Kit, Google Sheets).
- "Next post" and "all posts" triggers (resolver in section 9.8).
- Click tracking via short links, CTR and funnel analytics (triggers → DMs → clicks → leads).
- Opt-out keyword (`STOP`) honored globally per account.

### Phase 3: Pro and Agency
- Visual flow builder (Vue Flow / React Flow) storing a `flow_definition` JSON; the `FlowEngine` becomes graph-driven.
- AI intent matching (LLM classification of comments, with cost caps and caching).
- Team workspaces, roles (owner, admin, editor, viewer), white-label, client reports.
- Live-comment triggers.

---

## 5. Tech Stack and Configuration

| Layer | Choice |
|---|---|
| Framework | Laravel 11/12, PHP 8.3+ |
| Queue | Redis + Laravel Horizon (**separate Redis connection for queue/cache with `maxmemory-policy noeviction`**) |
| DB | MySQL 8 or PostgreSQL 16 |
| Frontend | Inertia + Vue 3 (or React), Tailwind |
| Billing | Laravel Cashier (Stripe or Paddle). **Razorpay is not supported by Cashier**; use a community package or your own webhook-driven subscription layer. Decide before building plans |
| Errors/metrics | Sentry, Horizon metrics, Pulse |
| Tests | Pest, `Http::fake()` |

```bash
composer require laravel/horizon laravel/cashier sentry/sentry-laravel
composer require --dev pestphp/pest pestphp/pest-plugin-laravel
```

### `.env`
```env
APP_URL=https://yourdomain.com

INSTAGRAM_APP_ID=
INSTAGRAM_APP_SECRET=
INSTAGRAM_WEBHOOK_VERIFY_TOKEN=
INSTAGRAM_REDIRECT_URI=https://yourdomain.com/instagram/callback
INSTAGRAM_GRAPH_VERSION=v23.0        # set to the current version

IG_PRIVATE_REPLIES_PER_HOUR=600      # keep ~20% under Meta's real limit
IG_COMMENT_REPLIES_PER_HOUR=600
IG_PRIVATE_REPLY_WINDOW_DAYS=7
IG_MESSAGING_WINDOW_HOURS=24
IG_TEMPLATES_WITH_QUICK_REPLIES=false
IG_STORE_RAW_EVENTS=true

QUEUE_CONNECTION=redis
CACHE_STORE=redis                    # required: Cache::add locks must be atomic
REDIS_QUEUE_CONNECTION=queue
```

### `config/instagram.php`
```php
<?php

return [
    'app_id'               => env('INSTAGRAM_APP_ID'),
    'app_secret'           => env('INSTAGRAM_APP_SECRET'),
    'webhook_verify_token' => env('INSTAGRAM_WEBHOOK_VERIFY_TOKEN'),
    'redirect_uri'         => env('INSTAGRAM_REDIRECT_URI'),
    'graph_version'        => env('INSTAGRAM_GRAPH_VERSION', 'v23.0'),
    'graph_base'           => 'https://graph.instagram.com',
    'oauth_token_url'      => 'https://api.instagram.com/oauth/access_token',

    'scopes' => [
        'instagram_business_basic',
        'instagram_business_manage_comments',
        'instagram_business_manage_messages',
    ],
    'webhook_fields' => ['comments', 'messages', 'messaging_postbacks', 'mentions'],

    'http' => ['timeout' => 10, 'connect_timeout' => 5],

    'limits' => [
        'private_replies_per_hour' => (int) env('IG_PRIVATE_REPLIES_PER_HOUR', 600),
        'comment_replies_per_hour' => (int) env('IG_COMMENT_REPLIES_PER_HOUR', 600),
        'private_reply_window_days' => (int) env('IG_PRIVATE_REPLY_WINDOW_DAYS', 7),
        'messaging_window_hours'    => (int) env('IG_MESSAGING_WINDOW_HOURS', 24),
        'public_reply_delay'        => [10, 90],   // seconds, random
        'follow_check_max_tries'    => 3,
    ],

    'templates_with_quick_replies' => (bool) env('IG_TEMPLATES_WITH_QUICK_REPLIES', false),
    'store_raw_events'             => (bool) env('IG_STORE_RAW_EVENTS', true),

    'token' => [
        'refresh_min_age_hours'   => 24,   // Meta requires token to be at least 24 h old
        'refresh_within_days'     => 15,
    ],
];
```

### `config/horizon.php` (supervisors, excerpt)
```php
'environments' => [
    'production' => [
        'supervisor-webhooks' => [
            'connection' => 'redis', 'queue' => ['instagram-webhooks'],
            'balance' => 'auto', 'minProcesses' => 2, 'maxProcesses' => 10,
            'tries' => 1, 'timeout' => 30,
        ],
        'supervisor-outbound' => [
            'connection' => 'redis', 'queue' => ['instagram-outbound'],
            'balance' => 'auto', 'minProcesses' => 2, 'maxProcesses' => 20,
            'tries' => 0, 'timeout' => 45,
        ],
        'supervisor-default' => [
            'connection' => 'redis', 'queue' => ['default', 'mail', 'sync'],
            'balance' => 'simple', 'maxProcesses' => 5,
        ],
    ],
],
```
In `config/queue.php`, keep `retry_after` greater than the largest job `timeout` (for example 90) so a slow job is never started twice.

---

## 6. Database Schema

Conventions: status columns are `string` backed by PHP enums (no MySQL `enum`, which is painful to alter); all tokens use the `encrypted` cast; every tenant table is reachable through `workspace_id` for scoping.

### 6.1 `create_workspaces_table`
```php
Schema::create('workspaces', function (Blueprint $table) {
    $table->id();
    $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
    $table->string('name');
    $table->string('plan')->default('free');                    // free, pro, agency
    $table->unsignedInteger('monthly_dm_limit')->default(1000);
    $table->unsignedInteger('dms_sent_this_month')->default(0);
    $table->unsignedSmallInteger('max_instagram_accounts')->default(1);
    $table->timestamp('billing_cycle_reset_at')->nullable();
    // Cashier columns (if Workspace is the billable model)
    $table->string('stripe_id')->nullable()->index();
    $table->string('pm_type')->nullable();
    $table->string('pm_last_four', 4)->nullable();
    $table->timestamp('trial_ends_at')->nullable();
    $table->timestamps();
});

Schema::create('workspace_members', function (Blueprint $table) {
    $table->id();
    $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('role')->default('editor');                  // owner, admin, editor, viewer
    $table->timestamps();
    $table->unique(['workspace_id', 'user_id']);
});
```

### 6.2 `create_instagram_accounts_table`
```php
Schema::create('instagram_accounts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
    $table->string('ig_user_id')->unique();          // professional account id (webhook entry.id)
    $table->string('ig_scoped_id')->nullable()->index(); // app-scoped id from /me, VERIFY which one webhooks use
    $table->string('username');
    $table->string('profile_picture_url', 1024)->nullable();
    $table->string('account_type')->default('BUSINESS');
    $table->text('access_token');                    // 'encrypted' cast
    $table->json('scopes')->nullable();
    $table->timestamp('token_expires_at');
    $table->timestamp('token_refreshed_at')->nullable();
    $table->boolean('is_webhook_subscribed')->default(false);
    $table->boolean('is_active')->default(true);
    $table->boolean('needs_reauth')->default(false);
    $table->string('last_error', 500)->nullable();
    $table->timestamp('last_error_at')->nullable();
    $table->timestamps();

    $table->index(['workspace_id', 'is_active']);
    $table->index(['is_active', 'needs_reauth', 'token_expires_at']);
});
```

### 6.3 `create_instagram_contacts_table`
Holds per-follower state: the 24-hour window, follow status, opt-out, and what the bot is currently waiting for.
```php
Schema::create('instagram_contacts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
    $table->string('igsid');
    $table->string('username')->nullable();
    $table->string('name')->nullable();
    $table->timestamp('last_interaction_at')->nullable();   // last inbound message or quick-reply tap
    $table->boolean('follows_business')->nullable();
    $table->timestamp('follow_checked_at')->nullable();
    $table->unsignedTinyInteger('follow_check_attempts')->default(0);
    $table->boolean('opted_out')->default(false);
    $table->timestamp('opted_out_at')->nullable();
    $table->string('awaiting')->nullable();                 // 'email', 'phone', null
    $table->foreignId('awaiting_automation_id')->nullable();
    $table->timestamp('awaiting_expires_at')->nullable();
    $table->json('state')->nullable();
    $table->timestamps();

    $table->unique(['instagram_account_id', 'igsid']);
    $table->index(['instagram_account_id', 'last_interaction_at']);
});
```

### 6.4 `create_automations_table`
```php
Schema::create('automations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
    $table->string('name');
    $table->string('status')->default('draft');             // AutomationStatus
    $table->integer('priority')->default(0);                // higher wins

    // Trigger
    $table->string('trigger_type');                         // TriggerType
    $table->string('media_scope')->default('specific');     // MediaScope
    $table->string('target_media_id')->nullable()->index();
    $table->string('target_media_permalink')->nullable();
    $table->timestamp('armed_at')->nullable();              // for next_post
    $table->string('baseline_media_id')->nullable();        // latest media when armed
    $table->string('match_type')->default('contains');      // MatchType
    $table->boolean('whole_word')->default(true);
    $table->json('keywords')->nullable();
    $table->boolean('include_replies')->default(false);     // fire on comment replies (parent_id)?

    // Dedupe
    $table->boolean('allow_repeat')->default(false);
    $table->unsignedInteger('repeat_cooldown_hours')->nullable();

    // Actions
    $table->boolean('reply_to_comment')->default(true);
    $table->json('comment_reply_variations')->nullable();
    $table->boolean('require_follow')->default(false);
    $table->boolean('collect_email')->default(false);
    $table->json('follow_gate_payload')->nullable();        // text + quick reply
    $table->json('follow_retry_payload')->nullable();
    $table->json('email_prompt_payload')->nullable();
    $table->json('dm_payload');                             // final message

    // Metrics
    $table->unsignedBigInteger('triggers_count')->default(0);   // every match
    $table->unsignedBigInteger('dms_sent_count')->default(0);
    $table->unsignedBigInteger('clicks_count')->default(0);
    $table->unsignedBigInteger('leads_count')->default(0);

    $table->timestamps();
    $table->softDeletes();

    $table->index(['instagram_account_id', 'status', 'trigger_type']);
});
```

`dm_payload` JSON contract (validate in a FormRequest):
```json
{
  "text": "Here is the guide you asked for 🎁",
  "buttons": [ { "title": "Get the guide", "url": "https://example.com/guide" } ],
  "quick_replies": [],
  "image_url": null
}
```
Rules: `text` ≤ 640 chars when buttons exist; ≤ 3 buttons; button title ≤ 20 chars; URLs must be `https`; quick reply title ≤ 20 chars; **buttons and quick_replies cannot both be set** unless `templates_with_quick_replies` is enabled.

### 6.5 `create_automation_logs_table`
```php
Schema::create('automation_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('automation_id')->constrained()->cascadeOnDelete();
    $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
    $table->foreignId('contact_id')->nullable()->constrained('instagram_contacts')->nullOnDelete();

    $table->string('comment_id')->nullable();
    $table->string('message_mid')->nullable();               // inbound DM / story event id
    $table->string('recipient_ig_id');
    $table->string('recipient_username')->nullable();
    $table->text('trigger_text')->nullable();
    $table->timestamp('triggered_at');                       // when we received it (start of 7-day window)

    $table->string('status')->default('queued');             // LogStatus
    $table->string('skip_reason')->nullable();               // duplicate_user, quota_exceeded, window_expired, opted_out...
    $table->timestamp('scheduled_for')->nullable();
    $table->boolean('quota_reserved')->default(false);
    $table->boolean('comment_replied')->default(false);
    $table->boolean('dm_sent')->default(false);
    $table->string('meta_message_id')->nullable();
    $table->string('error_code', 32)->nullable();
    $table->text('error_message')->nullable();
    $table->timestamp('dm_sent_at')->nullable();
    $table->timestamp('clicked_at')->nullable();
    $table->timestamps();

    $table->unique(['instagram_account_id', 'comment_id']);
    $table->unique(['instagram_account_id', 'message_mid']);
    $table->index(['automation_id', 'created_at']);
    $table->index(['automation_id', 'recipient_ig_id']);
    $table->index(['status', 'scheduled_for']);
});
```
MySQL allows several `NULL`s in a unique index, so comment-triggered and message-triggered rows coexist. This table grows into the millions: prune rows older than your retention (90 days is typical) with `Prunable` and keep aggregates in `automation_stats_daily`.

### 6.6 Leads, links, stats, webhook events
```php
Schema::create('leads', function (Blueprint $table) {
    $table->id();
    $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
    $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
    $table->foreignId('contact_id')->constrained('instagram_contacts')->cascadeOnDelete();
    $table->foreignId('automation_id')->constrained()->cascadeOnDelete();
    $table->string('email')->nullable();
    $table->string('phone')->nullable();
    $table->timestamp('consented_at');
    $table->string('consent_text', 500)->nullable();
    $table->string('sync_status')->default('pending');       // pending, synced, failed
    $table->timestamp('synced_at')->nullable();
    $table->timestamps();
    $table->unique(['contact_id', 'automation_id']);
});

Schema::create('short_links', function (Blueprint $table) {
    $table->id();
    $table->foreignId('automation_id')->constrained()->cascadeOnDelete();
    $table->string('code', 12)->unique();
    $table->text('destination_url');
    $table->string('label')->nullable();
    $table->unsignedBigInteger('clicks_count')->default(0);
    $table->timestamps();
});

Schema::create('link_clicks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('short_link_id')->constrained()->cascadeOnDelete();
    $table->foreignId('automation_log_id')->nullable()->constrained()->nullOnDelete();
    $table->string('ip_hash', 64)->nullable();
    $table->string('user_agent', 255)->nullable();
    $table->boolean('is_bot')->default(false);
    $table->timestamp('clicked_at');
    $table->index(['short_link_id', 'clicked_at']);
});

Schema::create('automation_stats_daily', function (Blueprint $table) {
    $table->foreignId('automation_id')->constrained()->cascadeOnDelete();
    $table->date('date');
    $table->unsignedInteger('triggers')->default(0);
    $table->unsignedInteger('dms_sent')->default(0);
    $table->unsignedInteger('comment_replies')->default(0);
    $table->unsignedInteger('clicks')->default(0);
    $table->unsignedInteger('leads')->default(0);
    $table->unsignedInteger('failures')->default(0);
    $table->primary(['automation_id', 'date']);
});

Schema::create('webhook_events', function (Blueprint $table) {
    $table->id();
    $table->string('instagram_account_id')->nullable()->index();   // raw entry.id
    $table->string('type', 32);                                    // comment, message, postback
    $table->string('external_id')->nullable()->unique();           // comment id / mid
    $table->json('payload');
    $table->string('status', 16)->default('received');             // received, processed, failed
    $table->text('error')->nullable();
    $table->timestamp('processed_at')->nullable();
    $table->timestamp('created_at')->useCurrent();
    $table->index('created_at');
});
```
Prune `webhook_events` after 14 days. Keep raw payloads off if you do not need replay (see `IG_STORE_RAW_EVENTS`), since payloads contain user text.

---

## 7. Enums and Models

```php
// app/Enums
enum TriggerType: string { case Comment = 'comment'; case StoryReply = 'story_reply'; case StoryMention = 'story_mention'; case DmKeyword = 'dm_keyword'; }
enum MediaScope: string { case Specific = 'specific'; case All = 'all'; case NextPost = 'next_post'; }
enum MatchType: string { case Exact = 'exact'; case Contains = 'contains'; case Any = 'any'; }
enum AutomationStatus: string { case Active = 'active'; case Paused = 'paused'; case Draft = 'draft'; }
enum LogStatus: string { case Queued = 'queued'; case Scheduled = 'scheduled'; case Sent = 'sent'; case Failed = 'failed'; case Skipped = 'skipped'; }
enum ApiErrorKind: string { case Token = 'token'; case Permission = 'permission'; case RateLimit = 'rate_limit'; case Permanent = 'permanent'; case Transient = 'transient'; }
```

```php
// app/Models/Workspace.php (excerpt)
public function reserveDm(): bool
{
    // Atomic: increments only if under the limit. Returns false when quota is exhausted.
    return static::whereKey($this->id)
        ->whereColumn('dms_sent_this_month', '<', 'monthly_dm_limit')
        ->increment('dms_sent_this_month') === 1;
}

public function releaseDm(): void
{
    static::whereKey($this->id)->where('dms_sent_this_month', '>', 0)->decrement('dms_sent_this_month');
}

public function canSendDm(): bool
{
    return $this->dms_sent_this_month < $this->monthly_dm_limit;
}
```

```php
// app/Models/InstagramAccount.php (excerpt)
protected function casts(): array
{
    return [
        'access_token' => 'encrypted',
        'scopes' => 'array',
        'token_expires_at' => 'datetime',
        'token_refreshed_at' => 'datetime',
        'needs_reauth' => 'boolean',
        'is_active' => 'boolean',
    ];
}

public function markNeedsReauth(string $reason): void
{
    $this->update(['needs_reauth' => true, 'last_error' => mb_substr($reason, 0, 500), 'last_error_at' => now()]);
    // notify owner once
    $this->workspace->owner->notify(new \App\Notifications\InstagramReauthRequired($this));
}
```

```php
// app/Models/Automation.php (excerpt)
protected function casts(): array
{
    return [
        'trigger_type' => TriggerType::class,
        'media_scope' => MediaScope::class,
        'match_type' => MatchType::class,
        'status' => AutomationStatus::class,
        'keywords' => 'array',
        'comment_reply_variations' => 'array',
        'dm_payload' => 'array',
        'follow_gate_payload' => 'array',
        'follow_retry_payload' => 'array',
        'email_prompt_payload' => 'array',
        'armed_at' => 'datetime',
    ];
}

protected static function booted(): void
{
    $flush = fn (Automation $a) => Cache::forget("ig:automations:{$a->instagram_account_id}");
    static::saved($flush);
    static::deleted($flush);
}
```

**Multi-tenant safety:** scope every dashboard query through `workspace_id`, use Policies (`AutomationPolicy`, `InstagramAccountPolicy`) and route-model binding that resolves through the current workspace. Background jobs always load by id and re-check `is_active` and `needs_reauth`.

---

## 8. Webhook Ingestion

### 8.1 Routes
```php
// routes/api.php  (API routes have no CSRF)
Route::get('/webhooks/instagram',  [InstagramWebhookController::class, 'verify']);
Route::post('/webhooks/instagram', [InstagramWebhookController::class, 'handle'])
    ->middleware(VerifyMetaSignature::class);

Route::post('/webhooks/instagram/deauthorize',    [InstagramDataController::class, 'deauthorize']);
Route::post('/webhooks/instagram/data-deletion',  [InstagramDataController::class, 'dataDeletion']);
Route::get('/instagram/deletion-status/{code}',   [InstagramDataController::class, 'status']);
```

### 8.2 `VerifyMetaSignature` middleware
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyMetaSignature
{
    public function handle(Request $request, Closure $next)
    {
        $header = (string) $request->header('X-Hub-Signature-256', '');

        if (! str_starts_with($header, 'sha256=')) {
            abort(401, 'Missing signature');
        }

        $expected = 'sha256=' . hash_hmac('sha256', $request->getContent(), (string) config('instagram.app_secret'));

        if (! hash_equals($expected, $header)) {
            logger()->warning('Invalid Instagram webhook signature', ['ip' => $request->ip()]);
            abort(401, 'Invalid signature');
        }

        return $next($request);
    }
}
```
If signatures fail in testing, check that `INSTAGRAM_APP_SECRET` is the **Instagram app secret** (Instagram product settings), not the main Meta app secret.

### 8.3 Controller
```php
<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessInstagramCommentJob;
use App\Jobs\ProcessInstagramMessageJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class InstagramWebhookController extends Controller
{
    public function verify(Request $request)
    {
        if ($request->query('hub_mode') === 'subscribe'
            && hash_equals((string) config('instagram.webhook_verify_token'), (string) $request->query('hub_verify_token'))) {
            return response((string) $request->query('hub_challenge'), 200)->header('Content-Type', 'text/plain');
        }

        return response('Forbidden', 403);
    }

    public function handle(Request $request)
    {
        $payload = $request->json()->all();

        if (($payload['object'] ?? null) !== 'instagram') {
            return response('IGNORED', 200);
        }

        $receivedAt = now()->getTimestamp();

        foreach ($payload['entry'] ?? [] as $entry) {
            $accountId = (string) ($entry['id'] ?? '');

            foreach ($entry['changes'] ?? [] as $change) {
                if (($change['field'] ?? '') !== 'comments') {
                    continue; // mentions / live_comments handled in later phases
                }

                $value = $change['value'] ?? [];
                $commentId = (string) ($value['id'] ?? '');
                $senderId = (string) ($value['from']['id'] ?? '');

                // Never react to our own comments (infinite-loop guard)
                if ($commentId === '' || $senderId === $accountId) {
                    continue;
                }

                if (Cache::add("ig:lock:comment:{$commentId}", 1, now()->addHours(6))) {
                    ProcessInstagramCommentJob::dispatch($accountId, $value, $receivedAt)
                        ->onQueue('instagram-webhooks');
                }
            }

            foreach ($entry['messaging'] ?? [] as $event) {
                $senderId = (string) ($event['sender']['id'] ?? '');

                if ($senderId === $accountId || isset($event['message']['is_echo'])) {
                    continue;
                }

                $eventId = (string) ($event['message']['mid'] ?? $event['postback']['mid'] ?? '');
                $lockKey = $eventId !== '' ? "ig:lock:msg:{$eventId}" : null;

                if ($lockKey === null || Cache::add($lockKey, 1, now()->addHours(6))) {
                    ProcessInstagramMessageJob::dispatch($accountId, $event, $receivedAt)
                        ->onQueue('instagram-webhooks');
                }
            }
        }

        return response('EVENT_RECEIVED', 200);
    }
}
```
The lock is only a fast filter. The real guarantee is the database unique key on the log table.

---

## 9. Core Services and Jobs

### 9.1 Keyword matching (`app/Support/KeywordMatcher.php`)
```php
<?php

namespace App\Support;

use App\Enums\MatchType;
use App\Models\Automation;

final class KeywordMatcher
{
    public static function normalize(string $s): string
    {
        if (class_exists(\Normalizer::class)) {
            $s = \Normalizer::normalize($s, \Normalizer::FORM_KC) ?: $s;
        }

        $s = mb_strtolower($s);
        // Keep letters, combining marks (\p{M}: vital for Hindi matras), digits and spaces.
        $s = preg_replace('/[^\p{L}\p{M}\p{N}\s]+/u', ' ', $s) ?? $s;

        return trim(preg_replace('/\s+/u', ' ', $s) ?? $s);
    }

    public static function matches(Automation $automation, string $text): bool
    {
        if ($automation->match_type === MatchType::Any) {
            return true;
        }

        $haystack = self::normalize($text);

        foreach ($automation->keywords ?? [] as $keyword) {
            $needle = self::normalize((string) $keyword);
            if ($needle === '') {
                continue; // emoji-only keywords normalize to empty; reject them in validation
            }

            $hit = match ($automation->match_type) {
                MatchType::Exact => $haystack === $needle,
                MatchType::Contains => $automation->whole_word
                    ? (bool) preg_match('/(?<![\p{L}\p{M}\p{N}])' . preg_quote($needle, '/') . '(?![\p{L}\p{M}\p{N}])/u', $haystack)
                    : str_contains($haystack, $needle),
            };

            if ($hit) {
                return true;
            }
        }

        return false;
    }
}
```
For scripts without spaces (Chinese, Japanese, Thai) set `whole_word = false` for that automation. Validate keywords so they contain at least one letter or digit after normalization.

### 9.2 Automation selection (`app/Services/AutomationMatcher.php`)
```php
<?php

namespace App\Services;

use App\Enums\MediaScope;
use App\Models\Automation;
use App\Models\InstagramAccount;
use App\Support\KeywordMatcher;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class AutomationMatcher
{
    /** @return Collection<int, Automation> */
    public function activeFor(InstagramAccount $account): Collection
    {
        return Cache::remember("ig:automations:{$account->id}", 120, fn () =>
            Automation::where('instagram_account_id', $account->id)
                ->where('status', 'active')
                ->get()
        );
    }

    public function firstMatch(
        Collection $automations,
        string $triggerType,
        ?string $mediaId,
        string $text,
        bool $isReply = false
    ): ?Automation {
        $specificity = fn (Automation $a) => match ($a->media_scope) {
            MediaScope::Specific => 0,
            MediaScope::NextPost => 1,
            MediaScope::All => 2,
        };

        return $automations
            ->filter(fn (Automation $a) => $a->trigger_type->value === $triggerType)
            ->filter(fn (Automation $a) => ! $isReply || $a->include_replies)
            ->filter(fn (Automation $a) => match ($a->media_scope) {
                MediaScope::All => true,
                MediaScope::Specific => $mediaId !== null && $a->target_media_id === $mediaId,
                MediaScope::NextPost => false,   // becomes Specific once the resolver binds it
            })
            ->filter(fn (Automation $a) => KeywordMatcher::matches($a, $text))
            ->sort(fn (Automation $a, Automation $b) =>
                [$b->priority, $specificity($a), $a->id] <=> [$a->priority, $specificity($b), $b->id])
            ->first();
    }
}
```
Only one automation can fire per comment (Meta allows one private reply per comment), so this picks a single winner: highest `priority`, then most specific scope, then oldest.

### 9.3 Send-slot allocator (replaces release-and-retry) (`app/Services/SendSlotAllocator.php`)
Instead of letting 2,000 jobs bounce off a limiter, each job is given its **own future send time** when it is created. This is atomic across workers and gives the dashboard an accurate ETA.

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Redis;

class SendSlotAllocator
{
    private const LUA = <<<'LUA'
local now = tonumber(ARGV[1])
local interval = tonumber(ARGV[2])
local nxt = tonumber(redis.call('GET', KEYS[1]) or '0')
if nxt < now then nxt = now end
redis.call('SET', KEYS[1], nxt + interval, 'PX', 7200000)
return tostring(nxt)
LUA;

    /** Returns the delay in seconds (float) until this account's next free slot. */
    public function allocate(string $bucket, string $igUserId, int $perHour): int
    {
        $intervalMs = (int) ceil(3_600_000 / max(1, $perHour));
        $nowMs = (int) (microtime(true) * 1000);

        $slotMs = (int) Redis::connection('default')->eval(self::LUA, 1, "ig:slot:{$bucket}:{$igUserId}", $nowMs, $intervalMs);

        return max(0, (int) ceil(($slotMs - $nowMs) / 1000));
    }

    /** After Meta returns a rate-limit error, push the whole account back. */
    public function pushBack(string $bucket, string $igUserId, int $seconds): void
    {
        $key = "ig:slot:{$bucket}:{$igUserId}";
        $until = (int) (microtime(true) * 1000) + ($seconds * 1000);
        $current = (int) Redis::connection('default')->get($key);

        if ($until > $current) {
            Redis::connection('default')->set($key, $until, 'PX', 7200000);
        }
    }
}
```
Buckets: `dm` (private replies and DMs) and `comment` (public replies), each with its own limit. The lock key expires after 2 hours of inactivity, so idle accounts do not leave keys behind.

### 9.4 Meta error model (`app/Services/Instagram/MetaApiException.php`)
```php
<?php

namespace App\Services\Instagram;

use App\Enums\ApiErrorKind;
use Illuminate\Http\Client\Response;
use RuntimeException;

class MetaApiException extends RuntimeException
{
    public function __construct(
        public readonly int $httpStatus,
        public readonly ?int $metaCode,
        public readonly ?int $metaSubcode,
        string $message,
        public readonly ?string $fbtraceId = null,
    ) {
        parent::__construct($message, $metaCode ?? $httpStatus);
    }

    public static function fromResponse(Response $r): self
    {
        $e = $r->json('error') ?? [];

        return new self(
            $r->status(),
            isset($e['code']) ? (int) $e['code'] : null,
            isset($e['error_subcode']) ? (int) $e['error_subcode'] : null,
            (string) ($e['message'] ?? $r->body()),
            $e['fbtrace_id'] ?? null,
        );
    }

    /** VERIFY the code lists against real errors in your logs and extend. */
    public function kind(): ApiErrorKind
    {
        $code = $this->metaCode;

        return match (true) {
            $code === 190 => ApiErrorKind::Token,
            in_array($code, [4, 17, 32, 613, 80002], true) || $this->httpStatus === 429 => ApiErrorKind::RateLimit,
            $code === 10 || ($code !== null && $code >= 200 && $code <= 299) => ApiErrorKind::Permission,
            $this->httpStatus >= 500 => ApiErrorKind::Transient,
            default => ApiErrorKind::Permanent,   // deleted comment, already replied, outside window...
        };
    }
}
```

### 9.5 Graph service (`app/Services/Instagram/InstagramGraphService.php`)
```php
<?php

namespace App\Services\Instagram;

use App\Models\InstagramAccount;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class InstagramGraphService
{
    private function base(): string
    {
        return rtrim(config('instagram.graph_base'), '/') . '/' . config('instagram.graph_version');
    }

    private function client(string $token): PendingRequest
    {
        return Http::withToken($token)
            ->acceptJson()
            ->timeout(config('instagram.http.timeout'))
            ->connectTimeout(config('instagram.http.connect_timeout'));
        // No ->retry() on POST: the queue decides what is safe to retry.
    }

    private function send(PendingRequest $req, string $method, string $url, array $data = []): array
    {
        $response = $method === 'get' ? $req->get($url, $data) : $req->post($url, $data);

        if ($response->failed()) {
            throw MetaApiException::fromResponse($response);
        }

        return $response->json() ?? [];
    }

    public function sendPrivateReply(InstagramAccount $a, string $commentId, array $message): array
    {
        return $this->send($this->client($a->access_token), 'post', "{$this->base()}/{$a->ig_user_id}/messages", [
            'recipient' => ['comment_id' => $commentId],
            'message' => $message,
        ]);
    }

    public function sendDirectMessage(InstagramAccount $a, string $igsid, array $message): array
    {
        return $this->send($this->client($a->access_token), 'post', "{$this->base()}/{$a->ig_user_id}/messages", [
            'recipient' => ['id' => $igsid],
            'message' => $message,
        ]);
    }

    public function replyToComment(InstagramAccount $a, string $commentId, string $text): array
    {
        return $this->send($this->client($a->access_token), 'post', "{$this->base()}/{$commentId}/replies", [
            'message' => $text,
        ]);
    }

    /** VERIFY field + permissions. Returns null when Meta does not tell us. */
    public function isUserFollowBusiness(InstagramAccount $a, string $igsid): ?bool
    {
        $data = $this->send($this->client($a->access_token), 'get', "{$this->base()}/{$igsid}", [
            'fields' => 'is_user_follow_business,username,name',
        ]);

        return array_key_exists('is_user_follow_business', $data) ? (bool) $data['is_user_follow_business'] : null;
    }

    public function listMedia(InstagramAccount $a, int $limit = 12, ?string $after = null): array
    {
        return $this->send($this->client($a->access_token), 'get', "{$this->base()}/me/media", array_filter([
            'fields' => 'id,caption,media_type,media_product_type,permalink,thumbnail_url,media_url,timestamp',
            'limit' => $limit,
            'after' => $after,
        ]));
    }

    public function getMedia(InstagramAccount $a, string $mediaId): array
    {
        return $this->send($this->client($a->access_token), 'get', "{$this->base()}/{$mediaId}", [
            'fields' => 'id,permalink,timestamp,media_product_type',
        ]);
    }

    public function subscribeWebhooks(InstagramAccount $a): array
    {
        return $this->send($this->client($a->access_token), 'post', "{$this->base()}/{$a->ig_user_id}/subscribed_apps", [
            'subscribed_fields' => implode(',', config('instagram.webhook_fields')),
        ]);
    }

    public function refreshLongLivedToken(string $token): array
    {
        return $this->send(
            Http::acceptJson()->timeout(10),
            'get',
            rtrim(config('instagram.graph_base'), '/') . '/refresh_access_token',
            ['grant_type' => 'ig_refresh_token', 'access_token' => $token]
        );
    }
}
```

### 9.6 Message builder (`app/Services/Instagram/MessageBuilder.php`)
```php
<?php

namespace App\Services\Instagram;

use App\Models\Automation;
use App\Models\AutomationLog;
use App\Services\ShortLinkService;
use Illuminate\Support\Str;

class MessageBuilder
{
    public function __construct(private ShortLinkService $links) {}

    public function build(array $payload, Automation $automation, ?AutomationLog $log = null): array
    {
        $text = (string) ($payload['text'] ?? '');
        $buttons = collect($payload['buttons'] ?? [])->take(3)->map(fn ($b) => [
            'type' => 'web_url',
            'url' => $this->links->urlFor($automation, (string) $b['url'], (string) $b['title'], $log),
            'title' => Str::limit((string) $b['title'], 20, ''),
        ])->values()->all();

        $quick = collect($payload['quick_replies'] ?? [])->take(13)->map(fn ($q) => [
            'content_type' => 'text',
            'title' => Str::limit((string) $q['title'], 20, ''),
            'payload' => "AUTO:{$automation->id}:" . strtoupper((string) $q['action']),
        ])->values()->all();

        if ($buttons !== []) {
            $message = ['attachment' => ['type' => 'template', 'payload' => [
                'template_type' => 'button',
                'text' => Str::limit($text, 640, ''),
                'buttons' => $buttons,
            ]]];

            if ($quick !== [] && config('instagram.templates_with_quick_replies')) {
                $message['quick_replies'] = $quick;
            }

            return $message;
        }

        $message = ['text' => $text];
        if ($quick !== []) {
            $message['quick_replies'] = $quick;
        }

        return $message;
    }
}
```
Quick-reply payload convention: `AUTO:{automationId}:{ACTION}` with actions `SEND`, `FOLLOWED`, `RETRY`. Parse it with one helper so the format lives in one place.

### 9.7 Jobs

**Shared trait: Meta error handling** (`app/Jobs/Concerns/HandlesMetaErrors.php`)
```php
<?php

namespace App\Jobs\Concerns;

use App\Enums\ApiErrorKind;
use App\Enums\LogStatus;
use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Services\Instagram\MetaApiException;
use App\Services\SendSlotAllocator;
use Illuminate\Http\Client\ConnectionException;

trait HandlesMetaErrors
{
    /**
     * Returns normally when the job should stop (already failed/released); rethrows for transient errors.
     */
    protected function handleMeta(\Throwable $e, InstagramAccount $account, AutomationLog $log, string $bucket): void
    {
        if ($e instanceof ConnectionException) {
            throw $e; // transient: counts toward maxExceptions, retried with backoff
        }

        if (! $e instanceof MetaApiException) {
            throw $e;
        }

        $stats = app(\App\Services\StatsRecorder::class);

        switch ($e->kind()) {
            case ApiErrorKind::RateLimit:
                app(SendSlotAllocator::class)->pushBack($bucket, $account->ig_user_id, 900);
                $this->release(900 + random_int(1, 60));
                return;

            case ApiErrorKind::Token:
                $account->markNeedsReauth('Access token invalid or expired');
                $this->failLog($log, $e, $stats);
                $this->fail($e);
                return;

            case ApiErrorKind::Permission:
            case ApiErrorKind::Permanent:
                $this->failLog($log, $e, $stats);
                $this->fail($e);
                return;

            case ApiErrorKind::Transient:
                throw $e;
        }
    }

    private function failLog(AutomationLog $log, MetaApiException $e, $stats): void
    {
        if ($log->quota_reserved) {
            $log->automation->instagramAccount->workspace->releaseDm();
        }

        $log->update([
            'status' => LogStatus::Failed,
            'quota_reserved' => false,
            'error_code' => (string) ($e->metaCode ?? $e->httpStatus),
            'error_message' => mb_substr($e->getMessage(), 0, 500),
        ]);

        $stats->incr($log->automation_id, 'failures');
    }
}
```

**`ProcessInstagramCommentJob`** (matching, dedupe, slot allocation)
```php
<?php

namespace App\Jobs;

use App\Enums\LogStatus;
use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Services\AutomationMatcher;
use App\Services\SendSlotAllocator;
use App\Services\StatsRecorder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessInstagramCommentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 30;
    public function backoff(): array { return [5, 30]; }

    public function __construct(public string $igAccountId, public array $comment, public int $receivedAt) {}

    public function handle(AutomationMatcher $matcher, SendSlotAllocator $slots, StatsRecorder $stats): void
    {
        $account = InstagramAccount::with('workspace')
            ->where(fn ($q) => $q->where('ig_user_id', $this->igAccountId)->orWhere('ig_scoped_id', $this->igAccountId))
            ->where('is_active', true)->where('needs_reauth', false)
            ->first();

        if (! $account) {
            return;
        }

        $commentId = (string) ($this->comment['id'] ?? '');
        $mediaId = (string) ($this->comment['media']['id'] ?? '');
        $text = trim((string) ($this->comment['text'] ?? ''));
        $igsid = (string) ($this->comment['from']['id'] ?? '');
        $username = (string) ($this->comment['from']['username'] ?? '');
        $isReply = ! empty($this->comment['parent_id']);

        $automation = $matcher->firstMatch($matcher->activeFor($account), 'comment', $mediaId, $text, $isReply);

        if (! $automation) {
            // "next post" arming happens here too, see section 9.8
            return;
        }

        $automation->increment('triggers_count');
        $stats->incr($automation->id, 'triggers');

        $contact = InstagramContact::firstOrCreate(
            ['instagram_account_id' => $account->id, 'igsid' => $igsid],
            ['username' => $username]
        );

        $base = [
            'automation_id' => $automation->id,
            'contact_id' => $contact->id,
            'recipient_ig_id' => $igsid,
            'recipient_username' => $username,
            'trigger_text' => mb_substr($text, 0, 1000),
            'triggered_at' => now()->setTimestamp($this->receivedAt),
        ];

        // Per-user dedupe
        if (! $automation->allow_repeat || $automation->repeat_cooldown_hours) {
            $query = AutomationLog::where('automation_id', $automation->id)
                ->where('recipient_ig_id', $igsid)->whereIn('status', ['scheduled', 'sent']);

            if ($automation->allow_repeat && $automation->repeat_cooldown_hours) {
                $query->where('created_at', '>=', now()->subHours($automation->repeat_cooldown_hours));
            }

            if ($query->exists()) {
                $this->recordSkip($account, $commentId, $base, 'duplicate_user');
                return;
            }
        }

        if ($contact->opted_out) {
            $this->recordSkip($account, $commentId, $base, 'opted_out');
            return;
        }

        try {
            $log = AutomationLog::create($base + [
                'instagram_account_id' => $account->id,
                'comment_id' => $commentId,
                'status' => LogStatus::Queued,
            ]);
        } catch (UniqueConstraintViolationException) {
            return; // webhook retry: this comment is already being handled
        }

        $delay = $slots->allocate('dm', $account->ig_user_id, config('instagram.limits.private_replies_per_hour'));
        $windowSeconds = config('instagram.limits.private_reply_window_days') * 86400 - 3600; // 1 h safety margin

        if ($delay > $windowSeconds) {
            $log->update(['status' => LogStatus::Skipped, 'skip_reason' => 'window_expired']);
            return;
        }

        $log->update(['status' => LogStatus::Scheduled, 'scheduled_for' => now()->addSeconds($delay)]);

        SendPrivateReplyJob::dispatch($log->id)->delay(now()->addSeconds($delay))->onQueue('instagram-outbound');
    }

    private function recordSkip(InstagramAccount $account, string $commentId, array $base, string $reason): void
    {
        try {
            AutomationLog::create($base + [
                'instagram_account_id' => $account->id, 'comment_id' => $commentId,
                'status' => LogStatus::Skipped, 'skip_reason' => $reason,
            ]);
        } catch (UniqueConstraintViolationException) {
            // already recorded
        }
    }
}
```

**`SendPrivateReplyJob`** (the DM to a comment, quota, error handling)
```php
<?php

namespace App\Jobs;

use App\Enums\LogStatus;
use App\Jobs\Concerns\HandlesMetaErrors;
use App\Models\AutomationLog;
use App\Services\Instagram\InstagramGraphService;
use App\Services\Instagram\MessageBuilder;
use App\Services\StatsRecorder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;

class SendPrivateReplyJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, HandlesMetaErrors;

    public int $tries = 0;            // unlimited attempts (release() consumes attempts)...
    public int $maxExceptions = 3;    // ...but only 3 real failures
    public int $timeout = 30;
    public function backoff(): array { return [30, 120, 600]; }

    public function retryUntil(): \DateTimeInterface
    {
        return now()->addDays(config('instagram.limits.private_reply_window_days'))->subHour();
    }

    public function middleware(): array
    {
        return [(new WithoutOverlapping("send-pr:{$this->logId}"))->releaseAfter(10)->expireAfter(60)];
    }

    public function __construct(public int $logId) {}

    public function handle(InstagramGraphService $graph, MessageBuilder $builder, StatsRecorder $stats): void
    {
        $log = AutomationLog::with(['automation', 'instagramAccount.workspace'])->find($this->logId);

        if (! $log || $log->dm_sent || $log->status === LogStatus::Skipped) {
            return;
        }

        $account = $log->instagramAccount;
        $automation = $log->automation;
        $workspace = $account->workspace;

        if (! $account->is_active || $account->needs_reauth || $automation->status->value !== 'active') {
            $log->update(['status' => LogStatus::Skipped, 'skip_reason' => 'account_or_automation_inactive']);
            return;
        }

        if ($log->triggered_at->lt(now()->subDays(config('instagram.limits.private_reply_window_days')))) {
            $log->update(['status' => LogStatus::Skipped, 'skip_reason' => 'window_expired']);
            return;
        }

        // Atomic plan quota. Reserve once, refund on permanent failure.
        if (! $log->quota_reserved) {
            if (! $workspace->reserveDm()) {
                $log->update(['status' => LogStatus::Skipped, 'skip_reason' => 'quota_exceeded']);
                return;
            }
            $log->update(['quota_reserved' => true]);
        }

        $payload = $automation->require_follow ? $automation->follow_gate_payload : $automation->dm_payload;

        try {
            $response = $graph->sendPrivateReply($account, $log->comment_id, $builder->build($payload, $automation, $log));
        } catch (\Throwable $e) {
            $this->handleMeta($e, $account, $log, 'dm');
            return;
        }

        $log->update([
            'status' => LogStatus::Sent,
            'dm_sent' => true,
            'dm_sent_at' => now(),
            'meta_message_id' => $response['message_id'] ?? null,
            'error_code' => null,
            'error_message' => null,
        ]);

        $automation->increment('dms_sent_count');
        $stats->incr($automation->id, 'dms_sent');

        // Public reply only AFTER the DM succeeded
        if ($automation->reply_to_comment && ! empty($automation->comment_reply_variations) && ! $log->comment_replied) {
            [$min, $max] = config('instagram.limits.public_reply_delay');
            SendPublicReplyJob::dispatch($log->id)->delay(now()->addSeconds(random_int($min, $max)))->onQueue('instagram-outbound');
        }
    }
}
```

**`SendPublicReplyJob`** (separate bucket, idempotent)
```php
<?php

namespace App\Jobs;

use App\Jobs\Concerns\HandlesMetaErrors;
use App\Models\AutomationLog;
use App\Services\Instagram\InstagramGraphService;
use App\Services\SendSlotAllocator;
use App\Services\StatsRecorder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPublicReplyJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, HandlesMetaErrors;

    public int $tries = 0;
    public int $maxExceptions = 3;
    public int $timeout = 30;
    public function backoff(): array { return [30, 120, 600]; }
    public function retryUntil(): \DateTimeInterface { return now()->addDay(); }

    public function __construct(public int $logId) {}

    public function handle(InstagramGraphService $graph, SendSlotAllocator $slots, StatsRecorder $stats): void
    {
        $log = AutomationLog::with(['automation', 'instagramAccount'])->find($this->logId);

        if (! $log || $log->comment_replied || ! $log->dm_sent) {
            return;
        }

        $account = $log->instagramAccount;

        // Honor the comment bucket: if the next slot is far away, re-dispatch instead of blocking a worker.
        $delay = $slots->allocate('comment', $account->ig_user_id, config('instagram.limits.comment_replies_per_hour'));
        if ($delay > 5) {
            $this->release($delay);
            return;
        }

        $text = collect($log->automation->comment_reply_variations)->random();
        $mention = $log->recipient_username ? "@{$log->recipient_username} " : '';

        try {
            $graph->replyToComment($account, $log->comment_id, $mention . $text);
        } catch (\Throwable $e) {
            // A failed public reply must not mark the whole log failed (the DM already went out).
            if ($e instanceof \App\Services\Instagram\MetaApiException) {
                if ($e->kind() === \App\Enums\ApiErrorKind::RateLimit) {
                    $slots->pushBack('comment', $account->ig_user_id, 900);
                    $this->release(900 + random_int(1, 60));
                    return;
                }
                if ($e->kind() !== \App\Enums\ApiErrorKind::Transient) {
                    return; // permanent: comment deleted, comments disabled...
                }
            }
            throw $e;
        }

        $log->update(['comment_replied' => true]);
        $stats->incr($log->automation_id, 'comment_replies');
    }
}
```

**`SendDirectMessageJob`** (messages inside the 24-hour window)
```php
<?php

namespace App\Jobs;

use App\Jobs\Concerns\HandlesMetaErrors;
use App\Models\Automation;
use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Services\Instagram\InstagramGraphService;
use App\Services\Instagram\MessageBuilder;
use App\Services\SendSlotAllocator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendDirectMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, HandlesMetaErrors;

    public int $tries = 0;
    public int $maxExceptions = 3;
    public int $timeout = 30;
    public function backoff(): array { return [15, 60, 300]; }
    public function retryUntil(): \DateTimeInterface { return now()->addHours(2); }

    public function __construct(
        public int $accountId,
        public int $contactId,
        public int $automationId,
        public array $payload,
        public ?int $logId = null,
        public bool $countsAsDelivery = false,   // true for the final message
    ) {}

    public function handle(InstagramGraphService $graph, MessageBuilder $builder, SendSlotAllocator $slots): void
    {
        $account = InstagramAccount::with('workspace')->find($this->accountId);
        $contact = InstagramContact::find($this->contactId);
        $automation = Automation::find($this->automationId);

        if (! $account || ! $contact || ! $automation || $account->needs_reauth || $contact->opted_out) {
            return;
        }

        // 24-hour messaging window
        $window = config('instagram.limits.messaging_window_hours');
        if (! $contact->last_interaction_at || $contact->last_interaction_at->lt(now()->subHours($window))) {
            if ($this->logId) {
                AutomationLog::whereKey($this->logId)->update(['status' => 'skipped', 'skip_reason' => 'window_closed']);
            }
            return;
        }

        $delay = $slots->allocate('dm', $account->ig_user_id, config('instagram.limits.private_replies_per_hour'));
        if ($delay > 5) {
            $this->release($delay);
            return;
        }

        $log = $this->logId ? AutomationLog::find($this->logId) : null;

        try {
            $graph->sendDirectMessage($account, $contact->igsid, $builder->build($this->payload, $automation, $log));
        } catch (\Throwable $e) {
            if ($log) {
                $this->handleMeta($e, $account, $log, 'dm');
            } else {
                throw $e;
            }
            return;
        }

        if ($this->countsAsDelivery && $log) {
            $log->update(['status' => 'sent', 'dm_sent' => true, 'dm_sent_at' => now()]);
        }
    }
}
```
> Billing note: decide whether follow-up messages count against `monthly_dm_limit`. A common rule is one count per automation run (the first DM), with follow-ups free. Whatever you choose, document it in your pricing page and keep it in one place (`reserveDm`).

**`ProcessInstagramMessageJob`** (DMs, quick replies, story replies and mentions, opt-out)
```php
<?php

namespace App\Jobs;

use App\Enums\LogStatus;
use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Services\AutomationMatcher;
use App\Services\FlowEngine;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessInstagramMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 30;
    public function backoff(): array { return [5, 30]; }

    public function __construct(public string $igAccountId, public array $event, public int $receivedAt) {}

    public function handle(AutomationMatcher $matcher, FlowEngine $flow): void
    {
        $account = InstagramAccount::with('workspace')
            ->where(fn ($q) => $q->where('ig_user_id', $this->igAccountId)->orWhere('ig_scoped_id', $this->igAccountId))
            ->where('is_active', true)->where('needs_reauth', false)->first();

        if (! $account) {
            return;
        }

        $igsid = (string) ($this->event['sender']['id'] ?? '');
        $message = $this->event['message'] ?? [];
        $postback = $this->event['postback'] ?? null;
        $mid = (string) ($message['mid'] ?? $postback['mid'] ?? '');
        $text = trim((string) ($message['text'] ?? ''));

        $contact = InstagramContact::firstOrCreate(['instagram_account_id' => $account->id, 'igsid' => $igsid]);
        $contact->update(['last_interaction_at' => now()]);   // opens/extends the 24 h window

        // 1. Opt-out
        if (in_array(mb_strtoupper($text), ['STOP', 'UNSUBSCRIBE'], true)) {
            $contact->update(['opted_out' => true, 'opted_out_at' => now(), 'awaiting' => null]);
            return;
        }

        // 2. Quick reply or postback → flow step
        $payload = $message['quick_reply']['payload'] ?? $postback['payload'] ?? null;
        if ($payload && preg_match('/^AUTO:(\d+):([A-Z_]+)$/', $payload, $m)) {
            $flow->handleAction($account, $contact, (int) $m[1], $m[2]);
            return;
        }

        // 3. Waiting for an email / phone
        if ($contact->awaiting && $contact->awaiting_expires_at?->isFuture() && $text !== '') {
            $flow->handleAnswer($account, $contact, $text);
            return;
        }

        // 4. Triggers: story reply, story mention, DM keyword
        $isStoryReply = isset($message['reply_to']['story']);                                  // VERIFY
        $isStoryMention = collect($message['attachments'] ?? [])->contains(fn ($a) => ($a['type'] ?? '') === 'story_mention'); // VERIFY

        $triggerType = match (true) {
            $isStoryMention => 'story_mention',
            $isStoryReply => 'story_reply',
            default => 'dm_keyword',
        };

        $mediaId = $message['reply_to']['story']['id'] ?? null;
        $automation = $matcher->firstMatch($matcher->activeFor($account), $triggerType, $mediaId, $text);

        if (! $automation) {
            return;
        }

        $automation->increment('triggers_count');

        try {
            $log = AutomationLog::create([
                'automation_id' => $automation->id,
                'instagram_account_id' => $account->id,
                'contact_id' => $contact->id,
                'message_mid' => $mid ?: null,
                'recipient_ig_id' => $igsid,
                'trigger_text' => mb_substr($text, 0, 1000),
                'triggered_at' => now()->setTimestamp($this->receivedAt),
                'status' => LogStatus::Queued,
            ]);
        } catch (UniqueConstraintViolationException) {
            return;
        }

        $flow->start($account, $contact, $automation, $log);
    }
}
```

### 9.8 Flow engine, follow gate, email capture (`app/Services/FlowEngine.php`)
```php
<?php

namespace App\Services;

use App\Jobs\SendDirectMessageJob;
use App\Models\Automation;
use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Models\Lead;
use App\Services\Instagram\InstagramGraphService;

class FlowEngine
{
    public function __construct(private InstagramGraphService $graph, private StatsRecorder $stats) {}

    /** Entry for DM, story reply and story mention triggers (comment triggers send through SendPrivateReplyJob). */
    public function start(InstagramAccount $account, InstagramContact $contact, Automation $automation, AutomationLog $log): void
    {
        $payload = $automation->require_follow ? $automation->follow_gate_payload : $automation->dm_payload;
        $final = ! $automation->require_follow && ! $automation->collect_email;

        $this->dispatchDm($account, $contact, $automation, $payload, $log, $final);
    }

    public function handleAction(InstagramAccount $account, InstagramContact $contact, int $automationId, string $action): void
    {
        $automation = Automation::where('instagram_account_id', $account->id)->find($automationId);
        if (! $automation) {
            return;
        }

        $log = AutomationLog::where('automation_id', $automationId)->where('contact_id', $contact->id)->latest('id')->first();

        if ($action === 'SEND') {          // first-message quick reply ("Send me the link!")
            $this->afterGate($account, $contact, $automation, $log);
            return;
        }

        if (in_array($action, ['FOLLOWED', 'RETRY'], true)) {
            if ($automation->require_follow && ! $this->userFollows($account, $contact)) {
                if ($contact->follow_check_attempts >= config('instagram.limits.follow_check_max_tries')) {
                    return; // stop nagging
                }
                $contact->increment('follow_check_attempts');
                $retry = $automation->follow_retry_payload ?: [
                    'text' => 'Looks like you are not following yet. Follow, then tap the button again 🙂',
                    'quick_replies' => [['title' => "I've followed ✅", 'action' => 'FOLLOWED']],
                ];
                $this->dispatchDm($account, $contact, $automation, $retry, $log, false);
                return;
            }

            $this->afterGate($account, $contact, $automation, $log);
        }
    }

    public function handleAnswer(InstagramAccount $account, InstagramContact $contact, string $text): void
    {
        $automation = Automation::find($contact->awaiting_automation_id);
        if (! $automation) {
            return;
        }

        if ($contact->awaiting === 'email') {
            $email = trim($text);
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->dispatchDm($account, $contact, $automation, ['text' => 'That does not look like a valid email. Please send it again 🙂'], null, false);
                return;
            }

            Lead::updateOrCreate(
                ['contact_id' => $contact->id, 'automation_id' => $automation->id],
                [
                    'workspace_id' => $account->workspace_id,
                    'instagram_account_id' => $account->id,
                    'email' => mb_strtolower($email),
                    'consented_at' => now(),
                    'consent_text' => 'Shared email in Instagram DM to receive the requested resource.',
                ]
            );

            $automation->increment('leads_count');
            $this->stats->incr($automation->id, 'leads');
            $contact->update(['awaiting' => null, 'awaiting_automation_id' => null, 'awaiting_expires_at' => null]);

            $log = AutomationLog::where('automation_id', $automation->id)->where('contact_id', $contact->id)->latest('id')->first();
            $this->dispatchDm($account, $contact, $automation, $automation->dm_payload, $log, true);
        }
    }

    private function afterGate(InstagramAccount $account, InstagramContact $contact, Automation $automation, ?AutomationLog $log): void
    {
        if ($automation->collect_email && ! Lead::where('contact_id', $contact->id)->where('automation_id', $automation->id)->exists()) {
            $contact->update([
                'awaiting' => 'email',
                'awaiting_automation_id' => $automation->id,
                'awaiting_expires_at' => now()->addHours(config('instagram.limits.messaging_window_hours')),
            ]);

            $prompt = $automation->email_prompt_payload ?: [
                'text' => "Reply with your email and I'll send it over. By sharing it you agree to receive this resource and related emails; reply STOP any time.",
            ];
            $this->dispatchDm($account, $contact, $automation, $prompt, $log, false);
            return;
        }

        $this->dispatchDm($account, $contact, $automation, $automation->dm_payload, $log, true);
    }

    private function userFollows(InstagramAccount $account, InstagramContact $contact): bool
    {
        $follows = $this->graph->isUserFollowBusiness($account, $contact->igsid);   // VERIFY
        $contact->update(['follows_business' => $follows, 'follow_checked_at' => now()]);

        return $follows === true;   // null (unknown) is treated as "not confirmed"; consider failing open for UX
    }

    private function dispatchDm($account, $contact, $automation, array $payload, ?AutomationLog $log, bool $final): void
    {
        SendDirectMessageJob::dispatch($account->id, $contact->id, $automation->id, $payload, $log?->id, $final)
            ->onQueue('instagram-outbound');
    }
}
```

**"Next post" resolver** (`php artisan instagram:resolve-next-post`, every 5 minutes). Instagram Login has no "new post published" webhook that I am aware of (**VERIFY**), so use polling plus an opportunistic bind.
1. When the user arms a rule, set `armed_at = now()` and `baseline_media_id` = the latest media id.
2. The command loads accounts that have armed automations, calls `listMedia(limit: 5)` once per account, and picks the first item whose `timestamp > armed_at` and whose `id != baseline_media_id`.
3. It sets `target_media_id`, `target_media_permalink`, `media_scope = specific`, then busts the automation cache.
4. Opportunistic bind: if a comment arrives on an unknown `media_id` while armed rules exist, call `getMedia($mediaId)` once, compare `timestamp` with `armed_at`, and bind immediately. This closes the 5-minute gap on the first comments.

Cost: one Graph call per armed account per run, which is negligible.

### 9.9 Stats recorder (`app/Services/StatsRecorder.php`)
```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class StatsRecorder
{
    private const COLUMNS = ['triggers', 'dms_sent', 'comment_replies', 'clicks', 'leads', 'failures'];

    public function incr(int $automationId, string $column, int $by = 1): void
    {
        if (! in_array($column, self::COLUMNS, true)) {
            return;
        }

        DB::table('automation_stats_daily')->upsert(
            [['automation_id' => $automationId, 'date' => today()->toDateString(), $column => $by]],
            ['automation_id', 'date'],
            [$column => DB::raw("{$column} + {$by}")]
        );
    }
}
```
Sends are throttled per account, so contention on one daily row is low. If you ever need more, buffer in Redis (`HINCRBY`) and flush every minute.

---

## 10. OAuth, Tokens, Webhook Subscription

### 10.1 Connect flow with `state` (CSRF protection)
```php
// InstagramOAuthController
public function redirect(Request $request)
{
    $this->authorize('connectAccount', $request->user()->currentWorkspace());

    $state = Str::random(40);
    $request->session()->put('ig_oauth_state', $state);
    $request->session()->put('ig_oauth_workspace', $request->user()->currentWorkspace()->id);

    return redirect()->away('https://www.instagram.com/oauth/authorize?' . http_build_query([
        'client_id' => config('instagram.app_id'),
        'redirect_uri' => config('instagram.redirect_uri'),
        'response_type' => 'code',
        'scope' => implode(',', config('instagram.scopes')),
        'state' => $state,
    ]));
}

public function callback(Request $request, InstagramOnboardingService $onboarding)
{
    abort_unless(
        hash_equals((string) $request->session()->pull('ig_oauth_state'), (string) $request->query('state')),
        403, 'Invalid OAuth state'
    );

    if ($request->has('error')) {
        return redirect()->route('accounts.index')->with('error', 'Instagram connection was cancelled.');
    }

    $workspace = Workspace::findOrFail($request->session()->pull('ig_oauth_workspace'));
    $this->authorize('connectAccount', $workspace);

    $onboarding->connect($workspace, (string) $request->query('code'));

    return redirect()->route('accounts.index')->with('success', 'Instagram connected.');
}
```

### 10.2 Onboarding service
```php
public function connect(Workspace $workspace, string $code): InstagramAccount
{
    // 1. code → short-lived token (form-encoded POST; response shape may be {access_token,user_id} or {data:[{...}]})
    $short = Http::asForm()->post(config('instagram.oauth_token_url'), [
        'client_id' => config('instagram.app_id'),
        'client_secret' => config('instagram.app_secret'),
        'grant_type' => 'authorization_code',
        'redirect_uri' => config('instagram.redirect_uri'),
        'code' => $code,
    ])->throw()->json();
    $short = $short['data'][0] ?? $short;

    // 2. short → long-lived (60 days)
    $long = Http::get(config('instagram.graph_base') . '/access_token', [
        'grant_type' => 'ig_exchange_token',
        'client_secret' => config('instagram.app_secret'),
        'access_token' => $short['access_token'],
    ])->throw()->json();

    // 3. Profile
    $me = Http::withToken($long['access_token'])
        ->get(config('instagram.graph_base') . '/' . config('instagram.graph_version') . '/me', [
            'fields' => 'id,user_id,username,account_type,profile_picture_url',
        ])->throw()->json();

    abort_if(
        $workspace->instagramAccounts()->count() >= $workspace->max_instagram_accounts
            && ! $workspace->instagramAccounts()->where('ig_user_id', $me['user_id'] ?? $me['id'])->exists(),
        422, 'Account limit reached for your plan.'
    );

    $account = InstagramAccount::updateOrCreate(
        ['ig_user_id' => (string) ($me['user_id'] ?? $me['id'])],
        [
            'workspace_id' => $workspace->id,
            'ig_scoped_id' => (string) $me['id'],
            'username' => $me['username'],
            'account_type' => $me['account_type'] ?? 'BUSINESS',
            'profile_picture_url' => $me['profile_picture_url'] ?? null,
            'access_token' => $long['access_token'],
            'token_expires_at' => now()->addSeconds((int) $long['expires_in']),
            'token_refreshed_at' => now(),
            'scopes' => config('instagram.scopes'),
            'is_active' => true,
            'needs_reauth' => false,
            'last_error' => null,
        ]
    );

    // 4. Webhook subscription per account (v1 described this but never called it)
    app(InstagramGraphService::class)->subscribeWebhooks($account);
    $account->update(['is_webhook_subscribed' => true]);

    return $account;
}
```
Guard against **account takeover**: if `ig_user_id` already belongs to another workspace, require the old workspace to disconnect first (or at minimum notify its owner) instead of silently moving it in `updateOrCreate`.

### 10.3 Token refresh (single policy)
```php
// app/Console/Commands/RefreshInstagramTokens.php, scheduled daily
InstagramAccount::query()
    ->where('is_active', true)
    ->where('needs_reauth', false)
    ->where('token_refreshed_at', '<=', now()->subHours(config('instagram.token.refresh_min_age_hours')))
    ->where('token_expires_at', '<=', now()->addDays(config('instagram.token.refresh_within_days')))
    ->each(function (InstagramAccount $a) use ($graph) {
        try {
            $r = $graph->refreshLongLivedToken($a->access_token);
            $a->update([
                'access_token' => $r['access_token'],
                'token_expires_at' => now()->addSeconds((int) $r['expires_in']),
                'token_refreshed_at' => now(),
            ]);
        } catch (\Throwable $e) {
            $a->markNeedsReauth('Token refresh failed: ' . $e->getMessage());   // also emails the owner
        }
    });

// Accounts whose token already expired cannot be refreshed: mark them for reauth.
InstagramAccount::where('is_active', true)->where('token_expires_at', '<', now())->each->markNeedsReauth('Token expired');
```
Send a warning email 7 days before expiry if the refresh keeps failing.

### 10.4 Scheduler (`routes/console.php`)
```php
Schedule::command('instagram:refresh-tokens')->dailyAt('02:00');
Schedule::command('instagram:resolve-next-post')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('workspaces:reset-quotas')->hourly();        // resets where billing_cycle_reset_at <= now()
Schedule::command('model:prune')->daily();                     // AutomationLog, WebhookEvent
Schedule::command('horizon:snapshot')->everyFiveMinutes();
```

---

## 11. Click Tracking (`/r/{code}`)

```php
// ShortLinkService::urlFor(Automation $a, string $url, string $label, ?AutomationLog $log): string
//   - validate scheme is https (reject javascript:, data:, and your own /r/ URLs to avoid loops)
//   - firstOrCreate ShortLink by (automation_id, md5(url)) with a random 8 char code
//   - append attribution: "?l={logId}.{sig}" where sig = substr(hash_hmac('sha256', $logId, app key), 0, 8)
//   - return route('short.redirect', $code) . '?l=...'

public function __invoke(Request $request, string $code)
{
    $link = ShortLink::where('code', $code)->firstOrFail();

    $ua = (string) $request->userAgent();
    // Link-preview crawlers (Instagram, Meta, WhatsApp) fetch URLs: do not count them as human clicks.
    $isBot = (bool) preg_match('/facebookexternalhit|facebot|Instagram.*bot|bot|crawler|spider|WhatsApp|Slackbot/i', $ua);

    $logId = $this->verifyAttribution((string) $request->query('l'));

    dispatch(function () use ($link, $logId, $isBot, $request, $ua) {
        LinkClick::create([
            'short_link_id' => $link->id,
            'automation_log_id' => $logId,
            'ip_hash' => hash('sha256', $request->ip() . config('app.key')),
            'user_agent' => mb_substr($ua, 0, 255),
            'is_bot' => $isBot,
            'clicked_at' => now(),
        ]);

        if (! $isBot) {
            $link->increment('clicks_count');
            $link->automation()->increment('clicks_count');
            if ($logId) {
                AutomationLog::whereKey($logId)->whereNull('clicked_at')->update(['clicked_at' => now()]);
            }
        }
    })->onQueue('default');

    return redirect()->away($link->destination_url, 302);
}
```
Redirect with `302` so the destination can change. Store only a hash of the IP, and apply a throttle middleware to the route to blunt click-spam.

---

## 12. Deauthorize and Data-Deletion Endpoints

Meta posts a `signed_request` (form field) to these URLs. Verify it with the app secret before acting.

```php
private function parseSignedRequest(string $signed): ?array
{
    [$sig, $payload] = array_pad(explode('.', $signed, 2), 2, null);
    if (! $sig || ! $payload) { return null; }

    $b64 = fn (string $s) => base64_decode(strtr($s, '-_', '+/'));
    $expected = hash_hmac('sha256', $payload, config('instagram.app_secret'), true);

    return hash_equals($expected, $b64($sig)) ? json_decode($b64($payload), true) : null;
}

public function dataDeletion(Request $request)
{
    $data = $this->parseSignedRequest((string) $request->input('signed_request'));
    abort_unless($data && isset($data['user_id']), 400);

    $code = (string) Str::uuid();
    DeleteInstagramDataJob::dispatch((string) $data['user_id'], $code);   // delete contact, leads, logs for that IGSID/account

    return response()->json([
        'url' => route('instagram.deletion.status', $code),
        'confirmation_code' => $code,
    ]);
}
```
`deauthorize` marks the account inactive and clears its token. `DeleteInstagramDataJob` must also remove the data you hold about *followers* (contacts, leads, logs) when the account owner requests it, and the status page must show the confirmation code.

---

## 13. Security, Privacy and Compliance

- **Secrets:** tokens encrypted at rest (`encrypted` cast, rotate `APP_KEY` with `APP_PREVIOUS_KEYS`); never log tokens or full webhook bodies in production application logs.
- **Webhooks:** signature middleware, constant-time compare, replay safety via DB unique keys, no business logic in the request cycle.
- **OAuth:** `state` verified, workspace bound in session, account-takeover guard (section 10.2).
- **Authorization:** policies on every model, workspace-scoped queries, tests that a user from workspace A cannot read B's automations or leads.
- **Input validation:** DM payload FormRequest (length limits, https-only URLs, no both-buttons-and-quick-replies unless enabled), keyword normalization check, max 50 keywords.
- **Open redirect/abuse:** only `http(s)` destinations, domain blocklist for known phishing/malware hosts, abuse report button, ability to disable a link globally.
- **Privacy law:** India's DPDP Act, GDPR, and CCPA where relevant. Store consent text and timestamp with every lead, include the opt-out keyword in email-capture prompts, provide export and delete for leads, publish Privacy Policy, Terms and a Data Deletion page, define retention (for example logs 90 days, webhook events 14 days).
- **Meta Platform Terms:** do not send promotional content outside the allowed windows, do not mislead users about automation, honor opt-outs, respect rate limits. Violations can disable your app.
- **Anti-spam humanization:** reply variations, random 10 to 90 s public-reply delay, no identical emoji-only replies, hard cap on public replies per hour.

---

## 14. Observability and Operations

- **Horizon:** alerts on queue wait time for `instagram-webhooks` above 10 s and `instagram-outbound` backlog; metrics snapshot every 5 minutes.
- **Dashboards (Pulse or Grafana):** webhook rate, jobs by status, Meta error rate by code, token-expiry histogram, quota usage per workspace.
- **Alerts (Sentry/Slack):** failure rate above 5% for 10 minutes, any spike of `Token` errors, signature failures, accounts stuck in `needs_reauth`.
- **Replay:** `php artisan instagram:replay-event {id}` re-dispatches a stored `webhook_events` row (the log unique keys keep it safe).
- **Capacity planning:** at 600 DMs per hour per account, a 10,000-comment Reel takes about 17 hours to drain. Show an ETA in the dashboard ("your DMs will finish around 3:40 PM") and warn when the ETA exceeds the 7-day window.
- **Redis hygiene:** `noeviction` on the queue Redis, separate DB or instance from cache, persistence (AOF) on, memory alert at 70%.
- **Database:** index review on `automation_logs`, scheduled pruning, read replica for analytics once volume grows.

---

## 15. Testing Plan (Pest)

| Test | What it proves |
|---|---|
| `webhook signature` | valid HMAC → 200, tampered body or wrong secret → 401 |
| `webhook idempotency` | same comment id twice → one job |
| `keyword matcher` dataset | "link", "LINK!", "Link 🔗", "unlink" (no), "blink" (no), Hindi examples, accents, exact vs contains |
| `automation priority` | specific beats all; higher priority beats lower |
| `slot allocator` | 100 allocations at 600/h → strictly increasing slots 6 s apart; `pushBack` moves them |
| `SendPrivateReplyJob` success | builds correct payload, sets log `sent`, dispatches public reply with delay |
| `SendPrivateReplyJob` errors | `Http::fake` with code 190 → account `needs_reauth`, job failed, quota refunded; code 4 → released, slot pushed back; deleted-comment error → failed once, no retry; 500 → retried |
| `quota` | 50 concurrent reservations with limit 10 → exactly 10 succeed |
| `dedupe` | same user, same automation twice → second skipped (`duplicate_user`) |
| `follow gate` | not following → nudge, max 3; following → final DM |
| `email capture` | invalid email re-prompt; valid → Lead created, final DM sent |
| `24h window` | contact last interaction 25 h ago → DM skipped with `window_closed` |
| `token refresh` | refreshes eligible tokens only; failures flag reauth |
| `load test` | 2,000 comment webhooks in 10 minutes → webhook p95 under 150 ms; all jobs scheduled; no overshoot of the limit in the fake Graph server |
| `tenant isolation` | cross-workspace access returns 403/404 everywhere |

Example:
```php
it('classifies an expired token as a reauth case and refunds quota', function () {
    Http::fake(['graph.instagram.com/*' => Http::response(['error' => ['code' => 190, 'message' => 'Invalid OAuth access token']], 400)]);

    $log = AutomationLog::factory()->scheduled()->create();
    dispatch_sync(new SendPrivateReplyJob($log->id));

    expect($log->fresh()->status)->toBe(LogStatus::Failed)
        ->and($log->instagramAccount->fresh()->needs_reauth)->toBeTrue()
        ->and($log->instagramAccount->workspace->fresh()->dms_sent_this_month)->toBe(0);
});
```

---

## 16. Meta App Setup and App Review

### 16.1 App configuration
1. Create the app at developers.facebook.com → type **Business**.
2. Add the **Instagram** product → **API setup with Instagram login**.
3. Webhooks: callback `https://yourdomain.com/api/webhooks/instagram`, verify token = `INSTAGRAM_WEBHOOK_VERIFY_TOKEN`, subscribe `comments`, `messages`, `messaging_postbacks`, `mentions`.
4. Set the OAuth redirect URI, Deauthorize callback, and Data Deletion callback (section 12).
5. Add Instagram Testers (Roles → Instagram Testers) and accept the invite inside Instagram (Settings → Website permissions → Tester invites).
6. Copy the **Instagram** App ID and App Secret (these can differ from the main app's).

### 16.2 Permissions
`instagram_business_basic`, `instagram_business_manage_comments`, `instagram_business_manage_messages`. Request only what you use; add `instagram_business_content_publish` or insights scopes later, not now.

### 16.3 App Review: pass the first time
1. **Business Verification** with legal documents (for India: GST certificate or Certificate of Incorporation, or Udyam registration plus a bank or utility statement). Start this early because it is the slowest step.
2. **Privacy Policy URL**, **Terms**, and **Data Deletion** URL or callback must be live, public, and accurate for your actual data handling.
3. **One screencast per permission**, with narration or captions, showing the full user journey in your real product (not mockups):
   - `instagram_business_basic`: Connect Instagram → OAuth screen → return to dashboard showing username, avatar, media grid.
   - `instagram_business_manage_comments`: create an automation with a public reply → comment from a tester account → show the reply appearing under the comment.
   - `instagram_business_manage_messages`: comment keyword → show the DM arriving with the link button in the inbox; also show a quick reply tap.
4. **Test instructions:** provide a tester login or clear steps, and ensure the reviewer can reproduce without waiting for a long queue (disable slot delays for the review account, or set a high per-hour limit there).
5. **Use-case text:** state that messages are sent only in response to a user-initiated comment, story reply or DM, within Meta's windows, and that users can opt out with STOP.
6. After approval, switch the app to **Live mode** and re-test with a non-tester account.

Common rejection causes: login screen not shown in the video, permission demonstrated that is not actually used, privacy policy missing deletion instructions, reviewer cannot reproduce the flow.

---

## 17. Build Order and Milestones (single developer, rough)

| Milestone | Scope | Est. |
|---|---|---|
| **M0 Foundations** | Laravel project, Horizon, Redis split, config, enums, migrations, Sentry, CI | 3 to 4 days |
| **M1 Meta access** | Meta app, tester account, OAuth with `state`, onboarding service, webhook subscription, signature middleware, **verification checklist (section 3)** | 1 week |
| **M2 Core engine** | Webhook controller, matcher, slot allocator, `ProcessInstagramCommentJob`, `SendPrivateReplyJob`, `SendPublicReplyJob`, error classification, quotas, logs | 1.5 weeks |
| **M3 Dashboard** | Inertia pages: accounts, media picker, automation CRUD with DM preview, logs, account health | 1.5 weeks |
| **M4 Conversations** | `ProcessInstagramMessageJob`, contacts, DM and story triggers, follow gate, email capture, leads, opt-out | 1.5 weeks |
| **M5 Growth** | Short links, analytics, next-post resolver, per-user dedupe UI, CSV export, integrations | 1 week |
| **M6 Billing** | Cashier (or Razorpay layer), plans, quota reset, upgrade prompts | 1 week |
| **M7 Hardening** | Load test, tenant-isolation tests, alerts, deletion callbacks, privacy pages | 1 week |
| **M8 App Review** | Business verification, screencasts, submission, fixes | 1 to 3 weeks (mostly waiting) |

Start **Business Verification in week 1**, in parallel with development.

---

## 18. Open Questions and Risks

1. **Meta limits and templates** (section 3) may differ from assumptions; the verification pass in M1 decides the DM composer rules.
2. **Policy risk:** Meta can tighten automation rules or review standards. Keep the product within user-initiated interactions and honor opt-outs.
3. **Follow check reliability:** if `is_user_follow_business` is unavailable or returns `null`, decide whether to fail open (send the link) or closed; failing open improves UX but weakens the gate.
4. **Billing in India:** Cashier lacks Razorpay support; decide Stripe/Paddle versus a custom Razorpay layer before pricing pages and quotas are final.
5. **What counts as a billable DM** (first message only vs all messages) must be fixed before launch and reflected in `reserveDm`.
6. **Id mapping** between `/me.id`, `/me.user_id` and webhook `entry.id` must be confirmed on a real account (the code matches both).
7. **Viral backlog expectations:** at Meta's real limit, very large Reels take hours or days to drain. Communicate this in the UI to avoid support tickets.

---

## 19. Appendix: File Map

```
app/
  Enums/                       TriggerType, MediaScope, MatchType, AutomationStatus, LogStatus, ApiErrorKind
  Http/Controllers/
    Webhooks/InstagramWebhookController.php
    Webhooks/InstagramDataController.php        (deauthorize, data deletion, status)
    InstagramOAuthController.php
    ShortLinkRedirectController.php
  Http/Middleware/VerifyMetaSignature.php
  Jobs/
    Concerns/HandlesMetaErrors.php
    ProcessInstagramCommentJob.php
    ProcessInstagramMessageJob.php
    SendPrivateReplyJob.php
    SendPublicReplyJob.php
    SendDirectMessageJob.php
    DeleteInstagramDataJob.php
  Models/                      Workspace, InstagramAccount, InstagramContact, Automation, AutomationLog, Lead, ShortLink, LinkClick, WebhookEvent
  Services/
    AutomationMatcher.php  FlowEngine.php  SendSlotAllocator.php  ShortLinkService.php  StatsRecorder.php
    InstagramOnboardingService.php
    Instagram/InstagramGraphService.php  Instagram/MessageBuilder.php  Instagram/MetaApiException.php
  Support/KeywordMatcher.php
  Console/Commands/            RefreshInstagramTokens, ResolveNextPost, ResetWorkspaceQuotas, ReplayWebhookEvent
config/instagram.php
docs/meta-verification.md
```

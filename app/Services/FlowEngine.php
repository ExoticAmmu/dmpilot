<?php

declare(strict_types=1);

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
    public function __construct(
        private InstagramGraphService $graph,
        private StatsRecorder $stats
    ) {}

    /**
     * Entry for DM, story reply and story mention triggers.
     */
    public function start(InstagramAccount $account, InstagramContact $contact, Automation $automation, AutomationLog $log): void
    {
        $payload = $automation->require_follow && ! empty($automation->follow_gate_payload)
            ? $automation->follow_gate_payload
            : ($automation->dm_payload ?? []);

        $final = ! $automation->require_follow && ! $automation->collect_email;

        $this->dispatchDm($account, $contact, $automation, $payload, $log, $final);
    }

    public function handleAction(InstagramAccount $account, InstagramContact $contact, int $automationId, string $action): void
    {
        $automation = Automation::where('instagram_account_id', $account->id)->find($automationId);
        if (! $automation) {
            return;
        }

        $log = AutomationLog::where('automation_id', $automationId)
            ->where('contact_id', $contact->id)
            ->latest('id')
            ->first();

        if ($action === 'SEND') {
            $this->afterGate($account, $contact, $automation, $log);

            return;
        }

        if (in_array($action, ['FOLLOWED', 'RETRY'], true)) {
            if ($automation->require_follow && ! $this->userFollows($account, $contact)) {
                $maxTries = (int) config('instagram.limits.follow_check_max_tries', 3);
                if ($contact->follow_check_attempts >= $maxTries) {
                    return; // stop nagging after max tries
                }

                $contact->increment('follow_check_attempts');

                $retry = $automation->follow_retry_payload ?: [
                    'text' => 'Looks like you are not following yet. Please follow, then tap the button below 🙂',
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
                $this->dispatchDm($account, $contact, $automation, [
                    'text' => 'That does not look like a valid email. Please reply with a valid email address 🙂',
                ], null, false);

                return;
            }

            Lead::updateOrCreate(
                [
                    'contact_id' => $contact->id,
                    'automation_id' => $automation->id,
                ],
                [
                    'workspace_id' => $account->workspace_id,
                    'instagram_account_id' => $account->id,
                    'email' => mb_strtolower($email),
                    'consented_at' => now(),
                    'consent_text' => 'Shared email in Instagram DM to receive requested resource.',
                    'sync_status' => 'pending',
                ]
            );

            $automation->increment('leads_count');
            $this->stats->incr($automation->id, 'leads');

            $contact->update([
                'awaiting' => null,
                'awaiting_automation_id' => null,
                'awaiting_expires_at' => null,
            ]);

            $log = AutomationLog::where('automation_id', $automation->id)
                ->where('contact_id', $contact->id)
                ->latest('id')
                ->first();

            $this->dispatchDm($account, $contact, $automation, $automation->dm_payload ?? [], $log, true);
        }
    }

    private function afterGate(InstagramAccount $account, InstagramContact $contact, Automation $automation, ?AutomationLog $log): void
    {
        if ($automation->collect_email && ! Lead::where('contact_id', $contact->id)->where('automation_id', $automation->id)->exists()) {
            $contact->update([
                'awaiting' => 'email',
                'awaiting_automation_id' => $automation->id,
                'awaiting_expires_at' => now()->addHours((int) config('instagram.limits.messaging_window_hours', 24)),
            ]);

            $prompt = $automation->email_prompt_payload ?: [
                'text' => 'Reply with your email and I will send it right over! (Reply STOP any time to opt out)',
            ];

            $this->dispatchDm($account, $contact, $automation, $prompt, $log, false);

            return;
        }

        $this->dispatchDm($account, $contact, $automation, $automation->dm_payload ?? [], $log, true);
    }

    private function userFollows(InstagramAccount $account, InstagramContact $contact): bool
    {
        $follows = $this->graph->isUserFollowBusiness($account, $contact->igsid);
        $contact->update([
            'follows_business' => $follows,
            'follow_checked_at' => now(),
        ]);

        return $follows === true;
    }

    private function dispatchDm(InstagramAccount $account, InstagramContact $contact, Automation $automation, array $payload, ?AutomationLog $log, bool $final): void
    {
        SendDirectMessageJob::dispatch(
            $account->id,
            $contact->id,
            $automation->id,
            $payload,
            $log?->id,
            $final
        )->onQueue('instagram-outbound');
    }
}

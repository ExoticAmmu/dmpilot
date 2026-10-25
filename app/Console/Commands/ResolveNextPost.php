<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\AutomationStatus;
use App\Enums\MediaScope;
use App\Models\Automation;
use App\Models\InstagramAccount;
use App\Services\Instagram\InstagramGraphService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ResolveNextPost extends Command
{
    protected $signature = 'instagram:resolve-next-post';

    protected $description = 'Resolve armed next_post automations when a new post is published';

    public function handle(InstagramGraphService $graph): int
    {
        $armedAutomations = Automation::query()
            ->where('status', AutomationStatus::Active)
            ->where('media_scope', MediaScope::NextPost)
            ->whereNotNull('armed_at')
            ->get();

        if ($armedAutomations->isEmpty()) {
            return self::SUCCESS;
        }

        $accountIds = $armedAutomations->pluck('instagram_account_id')->unique();
        $accounts = InstagramAccount::whereIn('id', $accountIds)
            ->where('is_active', true)
            ->where('needs_reauth', false)
            ->get()
            ->keyBy('id');

        foreach ($armedAutomations->groupBy('instagram_account_id') as $accountId => $automations) {
            /** @var InstagramAccount|null $account */
            $account = $accounts->get($accountId);
            if (! $account) {
                continue;
            }

            try {
                $response = $graph->listMedia($account, 5);
                $mediaItems = $response['data'] ?? [];

                foreach ($automations as $automation) {
                    $armedAt = $automation->armed_at;

                    foreach ($mediaItems as $media) {
                        $mediaId = (string) ($media['id'] ?? '');
                        $mediaTimestamp = isset($media['timestamp']) ? Carbon::parse($media['timestamp']) : null;

                        if ($mediaId === '' || $mediaId === $automation->baseline_media_id) {
                            continue;
                        }

                        if ($mediaTimestamp && $armedAt && $mediaTimestamp->gt($armedAt)) {
                            $automation->update([
                                'target_media_id' => $mediaId,
                                'target_media_permalink' => $media['permalink'] ?? null,
                                'media_scope' => MediaScope::Specific,
                            ]);

                            Cache::forget("ig:automations:{$account->id}");
                            $this->info("Bound next_post automation #{$automation->id} to media ID {$mediaId}");
                            break;
                        }
                    }
                }
            } catch (\Throwable $e) {
                $this->error("Failed to check media for account @{$account->username}: {$e->getMessage()}");
            }
        }

        return self::SUCCESS;
    }
}

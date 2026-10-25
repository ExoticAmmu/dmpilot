<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class DeleteInstagramDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $userId,
        public string $confirmationCode
    ) {}

    public function handle(): void
    {
        // $userId may be the professional account ig_user_id or an individual follower igsid
        $accounts = InstagramAccount::where('ig_user_id', $this->userId)
            ->orWhere('ig_scoped_id', $this->userId)
            ->get();

        foreach ($accounts as $account) {
            $account->update([
                'is_active' => false,
                'status' => 'disconnected',
                'access_token' => 'DELETED',
                'disconnected_at' => now(),
            ]);

            Lead::where('instagram_account_id', $account->id)->delete();
            AutomationLog::where('instagram_account_id', $account->id)->delete();
            InstagramContact::where('instagram_account_id', $account->id)->delete();
        }

        // Also clean up follower-level data if userId matches an igsid
        $contacts = InstagramContact::where('igsid', $this->userId)->get();
        foreach ($contacts as $contact) {
            Lead::where('contact_id', $contact->id)->delete();
            AutomationLog::where('contact_id', $contact->id)->delete();
            $contact->delete();
        }

        Cache::put("ig:data_deletion:{$this->confirmationCode}", [
            'user_id' => $this->userId,
            'status' => 'completed',
            'deleted_at' => now()->toIso8601String(),
        ], now()->addDays(30));
    }
}

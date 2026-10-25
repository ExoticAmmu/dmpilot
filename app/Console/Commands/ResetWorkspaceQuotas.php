<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Workspace;
use Illuminate\Console\Command;

class ResetWorkspaceQuotas extends Command
{
    protected $signature = 'workspaces:reset-quotas';

    protected $description = 'Reset monthly DM quota usage for workspaces whose billing cycle has elapsed';

    public function handle(): int
    {
        $workspaces = Workspace::query()
            ->whereNotNull('billing_cycle_reset_at')
            ->where('billing_cycle_reset_at', '<=', now())
            ->get();

        $count = 0;
        foreach ($workspaces as $workspace) {
            $workspace->update([
                'dms_sent_this_month' => 0,
                'billing_cycle_reset_at' => $workspace->billing_cycle_reset_at->addMonth(),
            ]);
            $count++;
        }

        $this->info("Reset monthly DM quotas for {$count} workspaces.");

        return self::SUCCESS;
    }
}

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workspaces', function (Blueprint $table) {
            if (! Schema::hasColumn('workspaces', 'plan')) {
                $table->string('plan')->default('free')->after('name');
            }
            if (! Schema::hasColumn('workspaces', 'monthly_dm_limit')) {
                $table->unsignedInteger('monthly_dm_limit')->default(1000)->after('plan');
            }
            if (! Schema::hasColumn('workspaces', 'dms_sent_this_month')) {
                $table->unsignedInteger('dms_sent_this_month')->default(0)->after('monthly_dm_limit');
            }
            if (! Schema::hasColumn('workspaces', 'max_instagram_accounts')) {
                $table->unsignedSmallInteger('max_instagram_accounts')->default(1)->after('dms_sent_this_month');
            }
            if (! Schema::hasColumn('workspaces', 'billing_cycle_reset_at')) {
                $table->timestamp('billing_cycle_reset_at')->nullable()->after('max_instagram_accounts');
            }
            if (! Schema::hasColumn('workspaces', 'stripe_id')) {
                $table->string('stripe_id')->nullable()->index()->after('billing_cycle_reset_at');
            }
            if (! Schema::hasColumn('workspaces', 'pm_type')) {
                $table->string('pm_type')->nullable()->after('stripe_id');
            }
            if (! Schema::hasColumn('workspaces', 'pm_last_four')) {
                $table->string('pm_last_four', 4)->nullable()->after('pm_type');
            }
            if (! Schema::hasColumn('workspaces', 'trial_ends_at')) {
                $table->timestamp('trial_ends_at')->nullable()->after('pm_last_four');
            }
        });
    }

    public function down(): void
    {
        Schema::table('workspaces', function (Blueprint $table) {
            $table->dropColumn([
                'plan',
                'monthly_dm_limit',
                'dms_sent_this_month',
                'max_instagram_accounts',
                'billing_cycle_reset_at',
                'stripe_id',
                'pm_type',
                'pm_last_four',
                'trial_ends_at',
            ]);
        });
    }
};

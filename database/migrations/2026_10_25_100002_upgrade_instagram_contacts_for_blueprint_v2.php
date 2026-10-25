<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instagram_contacts', function (Blueprint $table) {
            if (! Schema::hasColumn('instagram_contacts', 'follows_business')) {
                $table->boolean('follows_business')->nullable()->after('last_interaction_at');
            }
            if (! Schema::hasColumn('instagram_contacts', 'follow_checked_at')) {
                $table->timestamp('follow_checked_at')->nullable()->after('follows_business');
            }
            if (! Schema::hasColumn('instagram_contacts', 'follow_check_attempts')) {
                $table->unsignedTinyInteger('follow_check_attempts')->default(0)->after('follow_checked_at');
            }
            if (! Schema::hasColumn('instagram_contacts', 'opted_out')) {
                $table->boolean('opted_out')->default(false)->after('follow_check_attempts');
            }
            if (! Schema::hasColumn('instagram_contacts', 'opted_out_at')) {
                $table->timestamp('opted_out_at')->nullable()->after('opted_out');
            }
            if (! Schema::hasColumn('instagram_contacts', 'awaiting')) {
                $table->string('awaiting')->nullable()->after('opted_out_at');
            }
            if (! Schema::hasColumn('instagram_contacts', 'awaiting_automation_id')) {
                $table->foreignId('awaiting_automation_id')->nullable()->constrained('automations')->nullOnDelete()->after('awaiting');
            }
            if (! Schema::hasColumn('instagram_contacts', 'awaiting_expires_at')) {
                $table->timestamp('awaiting_expires_at')->nullable()->after('awaiting_automation_id');
            }
            if (! Schema::hasColumn('instagram_contacts', 'state')) {
                $table->json('state')->nullable()->after('awaiting_expires_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('instagram_contacts', function (Blueprint $table) {
            $table->dropForeign(['awaiting_automation_id']);
            $table->dropColumn([
                'follows_business',
                'follow_checked_at',
                'follow_check_attempts',
                'opted_out',
                'opted_out_at',
                'awaiting',
                'awaiting_automation_id',
                'awaiting_expires_at',
                'state',
            ]);
        });
    }
};

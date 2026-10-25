<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('automations', function (Blueprint $table) {
            if (! Schema::hasColumn('automations', 'priority')) {
                $table->integer('priority')->default(0)->after('status');
            }
            if (! Schema::hasColumn('automations', 'media_scope')) {
                $table->string('media_scope')->default('specific')->after('trigger_type');
            }
            if (! Schema::hasColumn('automations', 'target_media_id')) {
                $table->string('target_media_id')->nullable()->index()->after('media_scope');
            }
            if (! Schema::hasColumn('automations', 'target_media_permalink')) {
                $table->string('target_media_permalink')->nullable()->after('target_media_id');
            }
            if (! Schema::hasColumn('automations', 'armed_at')) {
                $table->timestamp('armed_at')->nullable()->after('target_media_permalink');
            }
            if (! Schema::hasColumn('automations', 'baseline_media_id')) {
                $table->string('baseline_media_id')->nullable()->after('armed_at');
            }
            if (! Schema::hasColumn('automations', 'match_type')) {
                $table->string('match_type')->default('contains')->after('baseline_media_id');
            }
            if (! Schema::hasColumn('automations', 'whole_word')) {
                $table->boolean('whole_word')->default(true)->after('match_type');
            }
            if (! Schema::hasColumn('automations', 'keywords')) {
                $table->json('keywords')->nullable()->after('whole_word');
            }
            if (! Schema::hasColumn('automations', 'include_replies')) {
                $table->boolean('include_replies')->default(false)->after('keywords');
            }
            if (! Schema::hasColumn('automations', 'allow_repeat')) {
                $table->boolean('allow_repeat')->default(false)->after('include_replies');
            }
            if (! Schema::hasColumn('automations', 'repeat_cooldown_hours')) {
                $table->unsignedInteger('repeat_cooldown_hours')->nullable()->after('allow_repeat');
            }
            if (! Schema::hasColumn('automations', 'reply_to_comment')) {
                $table->boolean('reply_to_comment')->default(true)->after('repeat_cooldown_hours');
            }
            if (! Schema::hasColumn('automations', 'comment_reply_variations')) {
                $table->json('comment_reply_variations')->nullable()->after('reply_to_comment');
            }
            if (! Schema::hasColumn('automations', 'require_follow')) {
                $table->boolean('require_follow')->default(false)->after('comment_reply_variations');
            }
            if (! Schema::hasColumn('automations', 'collect_email')) {
                $table->boolean('collect_email')->default(false)->after('require_follow');
            }
            if (! Schema::hasColumn('automations', 'follow_gate_payload')) {
                $table->json('follow_gate_payload')->nullable()->after('collect_email');
            }
            if (! Schema::hasColumn('automations', 'follow_retry_payload')) {
                $table->json('follow_retry_payload')->nullable()->after('follow_gate_payload');
            }
            if (! Schema::hasColumn('automations', 'email_prompt_payload')) {
                $table->json('email_prompt_payload')->nullable()->after('follow_retry_payload');
            }
            if (! Schema::hasColumn('automations', 'dm_payload')) {
                $table->json('dm_payload')->nullable()->after('email_prompt_payload');
            }
            if (! Schema::hasColumn('automations', 'triggers_count')) {
                $table->unsignedBigInteger('triggers_count')->default(0)->after('dm_payload');
            }
            if (! Schema::hasColumn('automations', 'dms_sent_count')) {
                $table->unsignedBigInteger('dms_sent_count')->default(0)->after('triggers_count');
            }
            if (! Schema::hasColumn('automations', 'clicks_count')) {
                $table->unsignedBigInteger('clicks_count')->default(0)->after('dms_sent_count');
            }
            if (! Schema::hasColumn('automations', 'leads_count')) {
                $table->unsignedBigInteger('leads_count')->default(0)->after('clicks_count');
            }
            if (! Schema::hasColumn('automations', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('automations', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'priority',
                'media_scope',
                'target_media_id',
                'target_media_permalink',
                'armed_at',
                'baseline_media_id',
                'match_type',
                'whole_word',
                'keywords',
                'include_replies',
                'allow_repeat',
                'repeat_cooldown_hours',
                'reply_to_comment',
                'comment_reply_variations',
                'require_follow',
                'collect_email',
                'follow_gate_payload',
                'follow_retry_payload',
                'email_prompt_payload',
                'dm_payload',
                'triggers_count',
                'dms_sent_count',
                'clicks_count',
                'leads_count',
            ]);
        });
    }
};

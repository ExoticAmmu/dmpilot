<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trigger_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('automation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->string('event_id')->nullable()->index(); // Meta comment_id or message_id for deduplication
            $table->string('recipient_igsid')->index();
            $table->string('recipient_username')->nullable();
            $table->string('trigger_source')->index(); // comment, message, story_reply, story_mention
            $table->text('input_text')->nullable();
            $table->string('matched_keyword')->nullable();
            $table->string('media_id')->nullable()->index(); // Post or Reel ID
            $table->string('status')->default('received')->index(); // received, queued, processing, completed, failed, skipped_24h_window, skipped_duplicate, rate_limited
            $table->text('response_sent')->nullable();
            $table->json('metadata')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->unique(['automation_id', 'event_id'], 'uniq_auto_event');
            $table->index(['instagram_account_id', 'status', 'created_at'], 'idx_trig_acc_status_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trigger_logs');
    }
};

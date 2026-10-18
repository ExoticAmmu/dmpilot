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
        Schema::create('automations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('trigger_type')->index(); // post_comment, reel_comment, story_reply, story_mention, direct_message
            $table->json('trigger_config')->nullable(); // media_ids, keywords, match_mode, comment_public_reply
            $table->json('flow_data')->nullable(); // Vue Flow nodes and edges graph structure
            $table->string('status')->default('draft')->index(); // draft, active, paused, archived
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('total_triggered_count')->default(0);
            $table->unsignedBigInteger('total_successful_sent_count')->default(0);
            $table->timestamps();

            $table->index(['instagram_account_id', 'status', 'trigger_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('automations');
    }
};

<?php

declare(strict_types=1);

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
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->string('ulid', 26)->unique();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained('instagram_contacts')->cascadeOnDelete();
            $table->string('ig_thread_id')->nullable()->index();
            $table->string('status', 32)->default('open'); // open, pending, snoozed, closed
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('handoff_until')->nullable();
            $table->text('last_message_preview')->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->unsignedInteger('unread_count')->default(0);
            $table->timestamps();

            $table->unique(['instagram_account_id', 'contact_id'], 'uniq_conv_account_contact');
            $table->index(['workspace_id', 'status', 'last_message_at'], 'idx_conv_ws_status_last_msg');
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('ulid', 26)->unique();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained('instagram_contacts')->cascadeOnDelete();
            $table->string('meta_message_id')->nullable()->unique();
            $table->string('direction', 16); // inbound, outbound
            $table->string('sender_type', 32); // contact, agent, automation, system
            $table->foreignId('sender_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('text')->nullable();
            $table->string('media_type', 32)->nullable(); // image, video, audio, file, share, story_mention
            $table->text('media_url')->nullable();
            $table->string('status', 32)->default('sent'); // queued, sending, sent, delivered, read, failed
            $table->string('error_code')->nullable();
            $table->text('error_message')->nullable();
            $table->string('reply_to_meta_id')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['conversation_id', 'created_at'], 'idx_msgs_conv_created');
            $table->index(['workspace_id', 'created_at'], 'idx_msgs_ws_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};

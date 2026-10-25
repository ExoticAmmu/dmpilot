<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('automation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('automation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('instagram_contacts')->nullOnDelete();

            $table->string('comment_id')->nullable();
            $table->string('message_mid')->nullable();
            $table->string('recipient_ig_id');
            $table->string('recipient_username')->nullable();
            $table->text('trigger_text')->nullable();
            $table->timestamp('triggered_at');

            $table->string('status')->default('queued');
            $table->string('skip_reason')->nullable();
            $table->timestamp('scheduled_for')->nullable();
            $table->boolean('quota_reserved')->default(false);
            $table->boolean('comment_replied')->default(false);
            $table->boolean('dm_sent')->default(false);
            $table->string('meta_message_id')->nullable();
            $table->string('error_code', 32)->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('dm_sent_at')->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->timestamps();

            $table->unique(['instagram_account_id', 'comment_id']);
            $table->unique(['instagram_account_id', 'message_mid']);
            $table->index(['automation_id', 'created_at']);
            $table->index(['automation_id', 'recipient_ig_id']);
            $table->index(['status', 'scheduled_for']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('automation_logs');
    }
};

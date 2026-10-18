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
        Schema::create('instagram_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->string('igsid'); // Instagram Scoped User ID
            $table->string('username')->nullable()->index();
            $table->string('name')->nullable();
            $table->text('profile_pic_url')->nullable();
            $table->timestamp('last_interaction_at')->nullable()->index(); // for 24-hour messaging window
            $table->string('last_interaction_type')->nullable(); // comment, direct_message, story_reply
            $table->json('tags')->nullable();
            $table->json('custom_fields')->nullable();
            $table->boolean('is_blocked')->default(false);
            $table->timestamps();

            $table->unique(['instagram_account_id', 'igsid'], 'uniq_ig_contact_igsid');
            $table->index(['instagram_account_id', 'last_interaction_at'], 'idx_ig_contact_last_interact');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instagram_contacts');
    }
};

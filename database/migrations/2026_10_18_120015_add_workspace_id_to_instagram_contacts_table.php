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
        Schema::table('instagram_contacts', function (Blueprint $table) {
            $table->foreignId('workspace_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('subscription_status', 32)->default('subscribed')->after('is_blocked'); // subscribed, unsubscribed, blocked
            $table->string('opt_in_source', 32)->default('dm')->after('subscription_status'); // dm, comment, story, referral, import
            $table->timestamp('last_user_message_at')->nullable()->after('last_interaction_at');
            $table->foreignId('assigned_user_id')->nullable()->after('opt_in_source')->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable()->after('assigned_user_id');

            $table->index(['workspace_id', 'last_interaction_at'], 'idx_contacts_ws_interact');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('instagram_contacts', function (Blueprint $table) {
            $table->dropForeign(['workspace_id']);
            $table->dropForeign(['assigned_user_id']);
            $table->dropIndex('idx_contacts_ws_interact');
            $table->dropColumn([
                'workspace_id',
                'first_name',
                'last_name',
                'subscription_status',
                'opt_in_source',
                'last_user_message_at',
                'assigned_user_id',
                'notes',
            ]);
        });
    }
};

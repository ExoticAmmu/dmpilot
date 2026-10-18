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
        Schema::table('instagram_accounts', function (Blueprint $table) {
            $table->foreignId('workspace_id')->nullable()->after('user_id')->constrained()->cascadeOnDelete();
            $table->string('ig_user_id')->nullable()->after('facebook_page_id')->index();
            $table->string('account_type')->default('BUSINESS')->after('username'); // BUSINESS, MEDIA_CREATOR
            $table->unsignedInteger('followers_count')->nullable()->after('account_type');
            $table->timestamp('token_refreshed_at')->nullable()->after('token_expires_at');
            $table->json('scopes')->nullable()->after('token_refreshed_at');
            $table->json('subscribed_fields')->nullable()->after('scopes');
            $table->string('status', 32)->default('connected')->after('is_active'); // connected, expiring_soon, needs_reconnect, permission_missing, rate_limited, disconnected, suspended_by_admin
            $table->timestamp('last_webhook_at')->nullable()->after('status');
            $table->string('last_error_code')->nullable()->after('last_webhook_at');
            $table->text('last_error_message')->nullable()->after('last_error_code');
            $table->foreignId('connected_by_user_id')->nullable()->after('last_error_message')->constrained('users')->nullOnDelete();
            $table->timestamp('connected_at')->nullable()->after('connected_by_user_id');
            $table->timestamp('disconnected_at')->nullable()->after('connected_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('instagram_accounts', function (Blueprint $table) {
            $table->dropForeign(['workspace_id']);
            $table->dropForeign(['connected_by_user_id']);
            $table->dropColumn([
                'workspace_id',
                'ig_user_id',
                'account_type',
                'followers_count',
                'token_refreshed_at',
                'scopes',
                'subscribed_fields',
                'status',
                'last_webhook_at',
                'last_error_code',
                'last_error_message',
                'connected_by_user_id',
                'connected_at',
                'disconnected_at',
            ]);
        });
    }
};

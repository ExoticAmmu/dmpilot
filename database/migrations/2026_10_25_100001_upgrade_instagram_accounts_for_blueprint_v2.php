<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instagram_accounts', function (Blueprint $table) {
            if (! Schema::hasColumn('instagram_accounts', 'ig_scoped_id')) {
                $table->string('ig_scoped_id')->nullable()->index()->after('ig_user_id');
            }
            if (! Schema::hasColumn('instagram_accounts', 'is_webhook_subscribed')) {
                $table->boolean('is_webhook_subscribed')->default(false)->after('token_refreshed_at');
            }
            if (! Schema::hasColumn('instagram_accounts', 'needs_reauth')) {
                $table->boolean('needs_reauth')->default(false)->after('is_active');
            }
            if (! Schema::hasColumn('instagram_accounts', 'last_error')) {
                $table->string('last_error', 500)->nullable()->after('needs_reauth');
            }
            if (! Schema::hasColumn('instagram_accounts', 'last_error_at')) {
                $table->timestamp('last_error_at')->nullable()->after('last_error');
            }
        });
    }

    public function down(): void
    {
        Schema::table('instagram_accounts', function (Blueprint $table) {
            $table->dropColumn([
                'ig_scoped_id',
                'is_webhook_subscribed',
                'needs_reauth',
                'last_error',
                'last_error_at',
            ]);
        });
    }
};

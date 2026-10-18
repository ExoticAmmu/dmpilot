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
        Schema::create('pending_social_signups', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->string('provider', 32);
            $table->string('provider_user_id');
            $table->string('provider_username')->nullable();
            $table->text('provider_avatar')->nullable();
            $table->text('provider_data'); // Encrypted payload of OAuth tokens and raw profile
            $table->string('email')->nullable()->index();
            $table->string('verification_code', 32)->nullable();
            $table->timestamp('expires_at');
            $table->timestamps();

            $table->index(['provider', 'provider_user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pending_social_signups');
    }
};

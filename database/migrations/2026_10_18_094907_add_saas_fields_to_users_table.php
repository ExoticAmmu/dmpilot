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
        Schema::table('users', function (Blueprint $table) {
            $table->string('timezone', 64)->default('UTC')->after('remember_token');
            $table->string('razorpay_customer_id')->nullable()->unique()->after('timezone');
            $table->string('avatar_url')->nullable()->after('razorpay_customer_id');
            $table->boolean('is_active')->default(true)->after('avatar_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['timezone', 'razorpay_customer_id', 'avatar_url', 'is_active']);
        });
    }
};

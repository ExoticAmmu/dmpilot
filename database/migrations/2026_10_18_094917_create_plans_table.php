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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('razorpay_plan_id')->nullable()->unique();
            $table->unsignedInteger('price')->default(0); // in smallest currency unit (e.g. paise)
            $table->string('currency', 3)->default('INR');
            $table->string('billing_interval')->default('monthly'); // monthly, yearly
            $table->unsignedInteger('monthly_dm_limit')->default(1000);
            $table->unsignedSmallInteger('max_instagram_accounts')->default(1);
            $table->json('features')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};

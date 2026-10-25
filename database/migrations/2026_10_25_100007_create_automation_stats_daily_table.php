<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('automation_stats_daily', function (Blueprint $table) {
            $table->foreignId('automation_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->unsignedInteger('triggers')->default(0);
            $table->unsignedInteger('dms_sent')->default(0);
            $table->unsignedInteger('comment_replies')->default(0);
            $table->unsignedInteger('clicks')->default(0);
            $table->unsignedInteger('leads')->default(0);
            $table->unsignedInteger('failures')->default(0);
            $table->primary(['automation_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('automation_stats_daily');
    }
};

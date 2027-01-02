<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Readings per story per day, for the dashboard and the analytics page.
 * "news.views" stays the running total.
 */
return new class () extends Migration {
    public function up(): void
    {
        Schema::create('news_daily_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('news_id')->constrained('news')->cascadeOnDelete();
            $table->date('day');
            $table->unsignedBigInteger('views')->default(0);

            $table->unique(['news_id', 'day']);
            $table->index(['day', 'news_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_daily_views');
    }
};

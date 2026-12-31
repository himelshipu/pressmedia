<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            // The foreign key is added with the events table.
            $table->unsignedBigInteger('event_id')->nullable();
            $table->foreignId('reporter_id')->nullable()->constrained()->nullOnDelete();
            $table->string('byline_text', 100)->nullable();
            // Who published it.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('shoulder')->nullable();
            $table->string('title');
            $table->string('sub_title')->nullable();
            $table->string('slug')->nullable();
            $table->string('excerpt', 500)->nullable();
            $table->foreignId('thumbnail_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('thumbnail_caption')->nullable();
            $table->string('status', 10)->default('draft');
            $table->boolean('is_breaking')->default(false);
            $table->boolean('is_lead')->default(false);
            $table->boolean('is_live')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->timestamp('published_at')->nullable();
            // Set once NewsPublished has been dispatched.
            $table->timestamp('announced_at')->nullable();
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index(['category_id', 'status', 'published_at']);
            $table->index(['reporter_id', 'status', 'published_at']);
            $table->index(['event_id', 'status', 'published_at']);
            $table->index(['is_breaking', 'published_at']);
            $table->index(['is_lead', 'published_at']);
            $table->index(['user_id', 'published_at']);
        });

        Schema::create('news_bodies', function (Blueprint $table) {
            $table->foreignId('news_id')->primary()->constrained('news')->cascadeOnDelete();
            $table->longText('body')->nullable();
        });

        Schema::create('news_tag', function (Blueprint $table) {
            $table->foreignId('news_id')->constrained('news')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['news_id', 'tag_id']);
            $table->index('tag_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_tag');
        Schema::dropIfExists('news_bodies');
        Schema::dropIfExists('news');
    }
};

<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\NewsStatus;
use App\Models\Category;
use App\Models\News;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['category_id' => Category::factory(), 'title' => fake()->sentence(), 'status' => NewsStatus::Draft];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => NewsStatus::Published,
            'published_at' => now()->subHour(),
            'announced_at' => now()->subHour(),
        ]);
    }
}

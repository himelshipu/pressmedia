<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\GalleryType;
use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'ভিডিও '.fake()->unique()->numberBetween(1, 99999),
            'slug' => 'gallery-'.fake()->unique()->numberBetween(1, 99999),
            'type' => GalleryType::Video,
            'items' => [['youtube' => 'aaaaaaaaaaa', 'caption' => '']],
            'published_at' => now()->subHour(),
        ];
    }
}

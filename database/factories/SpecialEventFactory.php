<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\SpecialEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SpecialEvent>
 */
class SpecialEventFactory extends Factory
{
    protected $model = SpecialEvent::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['name' => fake()->words(3, true), 'slug' => fake()->unique()->slug(3), 'starts_at' => now()->subDay(), 'is_active' => true];
    }
}

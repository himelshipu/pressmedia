<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Reporter;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reporter>
 */
class ReporterFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['name' => fake()->name(), 'slug' => fake()->unique()->slug(2), 'is_active' => true];
    }
}

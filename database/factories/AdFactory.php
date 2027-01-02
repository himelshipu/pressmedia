<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AdPosition;
use App\Enums\AdType;
use App\Models\Ad;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ad>
 */
class AdFactory extends Factory
{
    protected $model = Ad::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'position' => AdPosition::Header,
            'type' => AdType::AdSense,
            'code' => '<ins data-ad-client="ca-pub-1234567890" data-ad-slot="9876543210"></ins>',
            'is_active' => true,
        ];
    }
}

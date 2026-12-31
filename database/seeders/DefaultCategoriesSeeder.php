<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * The starting sections of a new site. The newsroom can change them later.
 * Safe to run again: existing categories are left as they are.
 */
class DefaultCategoriesSeeder extends Seeder
{
    private const CATEGORIES = [
        'national' => 'জাতীয়',
        'politics' => 'রাজনীতি',
        'economy' => 'অর্থনীতি',
        'international' => 'আন্তর্জাতিক',
        'country' => 'সারাদেশ',
        'sports' => 'খেলা',
        'entertainment' => 'বিনোদন',
        'technology' => 'প্রযুক্তি',
        'opinion' => 'মতামত',
    ];

    public function run(): void
    {
        $position = 0;

        foreach (self::CATEGORIES as $slug => $name) {
            Category::query()->firstOrCreate(['slug' => $slug], ['name' => $name, 'sort_order' => ++$position]);
        }
    }
}

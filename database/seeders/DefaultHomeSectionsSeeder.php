<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\SectionType;
use App\Models\Category;
use App\Models\HomeSection;
use Illuminate\Database\Seeder;

/**
 * The homepage a new site starts with. Needs the default categories, and does
 * nothing once a site has sections of its own.
 */
class DefaultHomeSectionsSeeder extends Seeder
{
    /** Category slug => [style, stories]. Neighbouring "list" blocks share a row. */
    private const CATEGORIES = [
        'national' => ['big-left', 5],
        'politics' => ['grid', 4],
        'economy' => ['list', 4],
        'international' => ['list', 4],
        'sports' => ['grid', 4],
        'entertainment' => ['big-left', 5],
        'opinion' => ['opinion', 4],
    ];

    public function run(): void
    {
        if (HomeSection::query()->exists()) {
            return;
        }

        $sections = [
            ['type' => SectionType::Breaking, 'items' => 8],
            ['type' => SectionType::Lead, 'items' => 4],
            ['type' => SectionType::Latest, 'items' => 6],
            ['type' => SectionType::MostRead, 'items' => 6, 'style' => 'day'],
        ];
        $categories = Category::query()->whereIn('slug', array_keys(self::CATEGORIES))->pluck('id', 'slug');

        foreach (self::CATEGORIES as $slug => [$style, $items]) {
            if (isset($categories[$slug])) {
                $sections[] = ['type' => SectionType::Category, 'category_id' => $categories[$slug], 'style' => $style, 'items' => $items];
            }
        }

        foreach ($sections as $order => $section) {
            HomeSection::query()->create([...$section, 'sort_order' => $order + 1]);
        }
    }
}

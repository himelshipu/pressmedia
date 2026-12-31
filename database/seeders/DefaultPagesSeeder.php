<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * The usual fixed pages, left empty: they appear on the site once written.
 */
class DefaultPagesSeeder extends Seeder
{
    private const PAGES = [
        'about' => 'আমাদের সম্পর্কে',
        'contact' => 'যোগাযোগ',
        'advertise' => 'বিজ্ঞাপন',
        'editorial-policy' => 'সম্পাদকীয় নীতি',
        'privacy' => 'গোপনীয়তা নীতি',
    ];

    public function run(): void
    {
        foreach (self::PAGES as $slug => $title) {
            Page::query()->firstOrCreate(['slug' => $slug], ['title' => $title]);
        }
    }
}

<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Role;
use App\Enums\SectionType;
use App\Models\Category;
use App\Models\DailyView;
use App\Models\HomePlacement;
use App\Models\HomeSection;
use App\Models\Media;
use App\Models\News;
use App\Models\Page;
use App\Models\Reporter;
use App\Models\SpecialEvent;
use App\Models\Tag;
use App\Models\User;
use App\Support\ContentCache;
use App\Support\Features;
use App\Support\Images;
use App\Support\MediaLibrary;
use App\Support\Settings;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * A made-up newspaper for looking at the design. Running it again replaces what
 * it made before (recorded in a file); accounts are never touched.
 *
 *     php artisan db:seed --class=DemoSeeder
 *
 * Pictures come from storage/app/demo-images: files named "reporter…" become
 * portraits, the rest story pictures. Without any, gradients are shown.
 */
class DemoSeeder extends Seeder
{
    private const RECORD = 'demo-content.json';

    /** Stories by their place in the list: homepage lead, breaking, live, event. */
    private const LEAD = [0, 1, 2, 3];

    private const BREAKING = [0, 2, 1];

    private const LIVE = 1;

    private const EVENT = [0, 9, 10, 14, 4, 28];

    /** Category slug => [style, stories], in the order of docs/design/html/home.html. */
    private const BLOCKS = [
        'national' => ['big-left', 5],
        'sports' => ['grid', 4],
        'economy' => ['list', 4],
        'international' => ['list', 4],
        'opinion' => ['opinion', 4],
    ];

    public const ADMIN_EMAIL = 'demo-admin@pressmedia.test';

    /**
     * The account the screenshot script signs in with. Made only on a
     * developer's machine, and only when .env names its password.
     */
    private function demoAdmin(): ?User
    {
        $password = (string) config('pressmedia.demo.admin_password');

        if ($password === '' || ! app()->environment('local', 'testing')) {
            return null;
        }

        $admin = User::query()->firstOrNew(['email' => self::ADMIN_EMAIL]);
        $admin->forceFill(['name' => 'Nasrin Akter', 'password' => $password, 'role' => Role::Admin, 'is_active' => true])->save();

        return $admin;
    }

    public function run(Images $images, MediaLibrary $library, Settings $settings, Features $features, ContentCache $content): void
    {
        if (app()->environment('production')) {
            $this->command?->error('Demo content is not for a live site.');

            return;
        }

        /*
         * The web server owns the file cache, so writing to it from a terminal
         * can fail half way. Seed against a throwaway cache, clear the real one
         * at the end.
         */
        $store = (string) config('cache.default');
        config(['cache.default' => 'array', 'queue.default' => 'sync']);

        /** @var array<string, mixed> $data */
        $data = require database_path('demo/content.php');

        $this->removePrevious();

        (new DefaultCategoriesSeeder())->run();
        (new DefaultPagesSeeder())->run();

        foreach ($data['settings'] as $key => $value) {
            $settings->set($key, $value);
        }

        $features->set('events', true);
        $features->set('live', true);

        $made = ['news' => [], 'media' => [], 'reporters' => [], 'events' => [], 'pages' => [], 'categories' => [], 'described' => [], 'files' => []];

        [$pictures, $portraits] = $this->pictures($library, $made);
        $categories = $this->categories($data, $made);
        $reporters = $this->reporters($data['reporters'], $portraits, $images, $made);

        $event = SpecialEvent::query()->create([...$data['event'], 'is_active' => true, 'starts_at' => now()->subWeek()]);
        $made['events'][] = $event->id;

        $stories = $this->stories($data, $categories, $reporters, $pictures, $event, $made);

        // Somebody has to have published them, or "Team today" stays empty.
        if ($admin = $this->demoAdmin()) {
            News::query()->whereKey($made['news'])->toBase()->update(['user_id' => $admin->id]);
        }
        $this->homepage($categories, $event, $stories);

        foreach ($data['pages'] as $slug => $text) {
            $page = Page::query()->where('slug', $slug)->whereNull('body')->first();

            if ($page) {
                $page->update(['body' => "<p>{$text}</p>"]);
                $made['pages'][] = $page->id;
            }
        }

        // Deleted first: a file left by another user cannot be written over.
        Storage::disk('local')->delete(self::RECORD);
        Storage::disk('local')->put(self::RECORD, (string) json_encode($made));

        config(['cache.default' => $store]);
        $this->clearCache($content);

        $this->command?->info(count($made['news']).' stories added.');

        if ($pictures === []) {
            $this->command?->warn('No pictures in '.config('pressmedia.demo_images').'; gradients are shown instead.');
        }
    }

    private function clearCache(ContentCache $content): void
    {
        try {
            $cleared = Cache::flush();
            $content->flush();
        } catch (Throwable) {
            $cleared = false;
        }

        if (! $cleared) {
            $this->command?->warn('The site cache could not be cleared. Run: sudo -u www-data php artisan cache:clear');
        }
    }

    /**
     * Takes away exactly what an earlier run (or the old demo command) made.
     */
    private function removePrevious(): void
    {
        /** @var array<string, list<int|string>> $old */
        $old = (array) json_decode((string) Storage::disk('local')->get(self::RECORD), true);

        $news = News::withTrashed()->whereKey($old['news'] ?? []);
        $tags = Tag::query()->whereIn('id', fn ($query) => $query->select('tag_id')->from('news_tag')->whereIn('news_id', $old['news'] ?? []))->pluck('id');
        $news->forceDelete();
        Tag::query()->whereKey($tags)->whereNotIn('id', fn ($query) => $query->select('tag_id')->from('news_tag'))->delete();

        SpecialEvent::query()->whereKey($old['events'] ?? [])->delete();

        $used = News::withTrashed()->whereNotNull('reporter_id')->select('reporter_id');

        foreach (Reporter::query()->whereKey($old['reporters'] ?? [])->whereNotIn('id', $used)->get() as $reporter) {
            if ($reporter->photo) {
                Storage::disk('public')->delete($reporter->photo);
            }

            $reporter->delete();
        }

        foreach (Media::query()->whereKey($old['media'] ?? [])->get() as $media) {
            Storage::disk('public')->delete([$media->path, ...array_values($media->sizes ?? [])]);
            $media->delete();
        }

        Storage::disk('public')->delete(array_map(strval(...), $old['files'] ?? []));
        Page::query()->whereKey($old['pages'] ?? [])->update(['body' => null]);
        Category::query()->whereKey($old['described'] ?? [])->update(['description' => null]);
        Category::query()->whereKey($old['categories'] ?? [])
            ->whereNotIn('id', News::withTrashed()->select('category_id'))
            ->delete();
    }

    /**
     * @param  array<string, list<int|string>>  $made
     * @return array{0: list<int>, 1: list<string>} story media ids and portrait files
     */
    private function pictures(MediaLibrary $library, array &$made): array
    {
        $files = glob(rtrim((string) config('pressmedia.demo_images'), '/').'/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG}', GLOB_BRACE) ?: [];
        natsort($files);

        $stories = [];
        $portraits = [];

        foreach ($files as $file) {
            if (str_starts_with(strtolower(basename($file)), 'reporter')) {
                $portraits[] = $file;

                continue;
            }

            $media = $library->add(new UploadedFile($file, basename($file), null, null, true), null, 'নমুনা ছবি');
            $stories[] = $made['media'][] = $media->id;
        }

        return [$stories, $portraits];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, list<int|string>>  $made
     * @return array<string, int> slug => id, sub-categories included
     */
    private function categories(array $data, array &$made): array
    {
        foreach ($data['subcategories'] as $parent => $children) {
            $parentId = Category::query()->where('slug', $parent)->value('id');
            $order = 0;

            foreach ($children as $slug => $name) {
                $child = Category::query()->firstOrCreate(['slug' => $slug], ['name' => $name, 'parent_id' => $parentId, 'sort_order' => ++$order, 'is_active' => true]);

                if ($child->wasRecentlyCreated) {
                    $made['categories'][] = $child->id;
                }
            }
        }

        foreach ($data['descriptions'] as $slug => $text) {
            $category = Category::query()->where('slug', $slug)->whereNull('description')->first();

            if ($category) {
                $category->update(['description' => $text]);
                $made['described'][] = $category->id;
            }
        }

        return Category::query()->pluck('id', 'slug')->map(fn ($id) => (int) $id)->all();
    }

    /**
     * @param  list<array{name: string, designation: string, bio: string}>  $people
     * @param  list<string>  $portraits
     * @param  array<string, list<int|string>>  $made
     * @return list<int>
     */
    private function reporters(array $people, array $portraits, Images $images, array &$made): array
    {
        $ids = [];

        foreach ($people as $i => $person) {
            $reporter = Reporter::query()->create([
                ...$person,
                'slug' => 'demo-reporter-'.($i + 1),
                'photo' => isset($portraits[$i]) ? $images->storeAvatar($portraits[$i], 'reporters') : null,
                'is_active' => true,
            ]);
            $ids[] = $made['reporters'][] = $reporter->id;
        }

        return $ids;
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, int>  $categories
     * @param  list<int>  $reporters
     * @param  list<int>  $pictures
     * @param  array<string, list<int|string>>  $made
     * @return array<string, list<int>> category slug => news ids, newest first
     */
    private function stories(array $data, array $categories, array $reporters, array $pictures, SpecialEvent $event, array &$made): array
    {
        $stories = [];
        $turn = [];
        $pool = $data['paragraphs'];

        foreach ($data['news'] as $n => [$category, $child, $shoulder, $title, $standfirst, $tags]) {
            $writers = $data['bylines'][$category];
            $writer = $writers[($turn[$category] = ($turn[$category] ?? -1) + 1) % count($writers)];
            $paragraphs = [$standfirst];

            // Four to six paragraphs in all.
            for ($i = 0; $i < 3 + $n % 3; $i++) {
                $paragraphs[] = $pool[($n + $i) % count($pool)];
            }

            $body = '';

            foreach ($paragraphs as $i => $text) {
                $body .= "<p>{$text}</p>";
                $body .= match ($i) {
                    1 => "<blockquote><p>{$data['quote']}</p></blockquote>",
                    2 => "<h3>{$data['subheading']}</h3>",
                    default => '',
                };
            }

            $news = new News([
                'category_id' => $categories[$child ?? $category],
                'event_id' => in_array($n, self::EVENT, true) ? $event->id : null,
                'reporter_id' => $writer === null ? null : $reporters[$writer],
                'byline_text' => $writer === null ? 'নিজস্ব প্রতিবেদক' : null,
                'shoulder' => $shoulder,
                'title' => $title,
                'sub_title' => $standfirst,
                'slug' => 'demo-'.($n + 1),
                'excerpt' => $standfirst,
                'thumbnail_id' => $pictures === [] ? null : $pictures[$n % count($pictures)],
                'thumbnail_caption' => 'প্রতীকী ছবি। ছবি: নমুনা বার্তা',
                'is_breaking' => in_array($n, self::BREAKING, true),
                'is_lead' => in_array($n, self::LEAD, true),
                'is_live' => $n === self::LIVE,
                // The first ones within the last hour, the rest spread over some days.
                'published_at' => now()->subMinutes(10 + ($n < 8 ? $n * 8 : 60 + ($n - 8) * 95)),
            ]);
            $news->forceFill(['status' => 'published', 'announced_at' => now(), 'views' => 1000 - (($n * 37) % 40) * 20])->save();
            // A spread over the last week, so the reports have something to show.
            for ($ago = 0; $ago < 7; $ago++) {
                DailyView::query()->insert(['news_id' => $news->id, 'day' => now()->subDays($ago)->toDateString(), 'views' => (($n * 37 + $ago * 11) % 40) + 3]);
            }
            $news->body()->create(['body' => $body]);
            $news->tags()->attach(array_map(fn (string $tag) => Tag::named($tag)->id, $tags));

            $made['news'][] = $news->id;
            $stories[$category][] = $news->id;
        }

        return $stories;
    }

    /**
     * @param  array<string, int>  $categories
     * @param  array<string, list<int>>  $stories
     */
    private function homepage(array $categories, SpecialEvent $event, array $stories): void
    {
        HomeSection::query()->delete();

        // Each section with the stories pinned to the top of it.
        $sections = [
            [['type' => SectionType::Breaking, 'items' => 8], []],
            [['type' => SectionType::Event, 'event_id' => $event->id, 'style' => 'banner', 'items' => 3], []],
            [['type' => SectionType::Lead, 'items' => 4], [$stories['economy'][0], $stories['national'][0]]],
            [['type' => SectionType::Latest, 'items' => 6], []],
            [['type' => SectionType::MostRead, 'items' => 6, 'style' => 'week'], []],
        ];

        foreach (self::BLOCKS as $slug => [$style, $items]) {
            // National and economy lost their first stories to the lead block.
            $pin = $stories[$slug][in_array($slug, ['national', 'economy'], true) ? 2 : 0];
            $sections[] = [['type' => SectionType::Category, 'category_id' => $categories[$slug], 'style' => $style, 'items' => $items], [$pin]];
        }

        foreach ($sections as $order => [$attributes, $pins]) {
            $section = HomeSection::query()->create([...$attributes, 'sort_order' => $order + 1]);

            foreach ($pins as $position => $id) {
                HomePlacement::query()->create(['home_section_id' => $section->id, 'news_id' => $id, 'position' => $position + 1]);
            }
        }
    }
}

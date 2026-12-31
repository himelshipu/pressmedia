<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Media;
use App\Models\News;
use App\Models\Page;
use App\Models\Reporter;
use App\Models\Tag;
use App\Support\ContentCache;
use App\Support\Images;
use Database\Seeders\DefaultPagesSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Sample content for looking at the design on a developer's machine. What it
 * creates is written down, so --remove takes away exactly that.
 */
class DemoContent extends Command
{
    private const RECORD = 'demo-content.json';

    private const COLOURS = ['#4d6b88', '#5b7f63', '#a9813f', '#8c5a4a', '#5e5f86'];

    protected $signature = 'demo:content {--remove : Delete what an earlier run created}';

    protected $description = 'Add or remove sample stories (local only)';

    public function handle(Images $images, ContentCache $cache): int
    {
        if (! app()->environment('local')) {
            $this->components->error('Sample content is for local development only.');

            return self::FAILURE;
        }

        $disk = Storage::disk('local');

        if ($this->option('remove')) {
            $this->remove((array) json_decode((string) $disk->get(self::RECORD), true));
            $disk->delete(self::RECORD);
        } elseif ($disk->exists(self::RECORD)) {
            $this->components->warn('Sample content is already there. Use --remove first.');

            return self::SUCCESS;
        } else {
            $disk->put(self::RECORD, (string) json_encode($this->create($images)));
        }

        $cache->flush();
        $this->components->info('Done.');

        return self::SUCCESS;
    }

    /**
     * @return array<string, list<int>|list<string>>
     */
    private function create(Images $images): array
    {
        /** @var array{reporters: list<array{name: string, designation: string}>, news: array<string, list<array{string, string}>>, paragraphs: list<string>, pages: array<string, string>} $content */
        $content = require database_path('demo/content.php');
        $made = ['reporters' => [], 'media' => [], 'news' => [], 'pages' => [], 'files' => []];

        foreach ($content['reporters'] as $i => $data) {
            $made['reporters'][] = Reporter::query()->create([...$data, 'slug' => 'sample-'.($i + 1).'-'.Str::lower(Str::random(4)), 'is_active' => true])->id;
        }

        $manager = ImageManager::usingDriver(Driver::class);
        $pictures = [];

        foreach (self::COLOURS as $colour) {
            $path = 'media/demo/'.Str::uuid().'.webp';
            $images->store($manager->createImage(1200, 675)->fill($colour), $path);
            $made['files'][] = $path;
            $pictures[] = $made['media'][] = Media::query()->create(['path' => $path, 'width' => 1200, 'height' => 675, 'alt' => 'নমুনা ছবি'])->id;
        }

        $tag = Tag::named('নমুনা');
        $body = implode('', array_map(fn (string $text) => "<p>{$text}</p>", $content['paragraphs']));
        $n = 0;

        foreach ($content['news'] as $slug => $stories) {
            $categoryId = Category::query()->where('slug', $slug)->value('id');

            if ($categoryId === null) {
                continue;
            }

            foreach ($stories as [$title, $excerpt]) {
                $news = new News([
                    'category_id' => $categoryId,
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'thumbnail_id' => $pictures[$n % count($pictures)],
                    'reporter_id' => $made['reporters'][$n % 2],
                    'is_breaking' => $n < 3,
                    'published_at' => now()->subMinutes(20 + $n * 37),
                ]);
                $news->forceFill(['status' => 'published', 'announced_at' => now()])->save();
                $news->body()->create(['body' => "<p>{$excerpt}</p>".$body]);
                $news->tags()->attach($tag);
                $made['news'][] = $news->id;
                $n++;
            }
        }

        (new DefaultPagesSeeder())->run();

        foreach ($content['pages'] as $slug => $text) {
            $page = Page::query()->where('slug', $slug)->whereNull('body')->first();

            if ($page) {
                $page->update(['body' => "<p>{$text}</p>"]);
                $made['pages'][] = $page->id;
            }
        }

        return $made;
    }

    /**
     * @param  array<string, mixed>  $made
     */
    private function remove(array $made): void
    {
        News::withTrashed()->whereKey($made['news'] ?? [])->forceDelete();
        Reporter::query()->whereKey($made['reporters'] ?? [])->whereNotIn('id', News::withTrashed()->whereNotNull('reporter_id')->select('reporter_id'))->delete();
        Media::query()->whereKey($made['media'] ?? [])->delete();
        Page::query()->whereKey($made['pages'] ?? [])->update(['body' => null]);
        Storage::disk('public')->delete($made['files'] ?? []);
    }
}

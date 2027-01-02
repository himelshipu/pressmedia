<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\Media;
use App\Models\News;
use App\Models\User;
use App\Support\MediaLibrary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('offers every stored width and makes a social picture', function () {
    Storage::fake('public');
    config(['queue.default' => 'sync']);

    $media = app(MediaLibrary::class)->add(UploadedFile::fake()->image('a.jpg', 1600, 900), User::factory()->create())->refresh();
    [$first] = News::factory()->count(2)->published()->create(['thumbnail_id' => $media->id, 'category_id' => Category::factory()->create()->id]);

    expect($media->srcset())->toContain('150w')->toContain('400w')->toContain('800w')->toContain('1200w')
        ->and(getimagesize(Storage::disk('public')->path($media->sizes[Media::SOCIAL])))->toMatchArray([1200, 630]);

    $this->get($first->load('category')->url())->assertSee('srcset="', false)->assertSee('fetchpriority="high"', false)->assertSee('loading="lazy"', false);
});

it('claims no width a small picture does not have', function () {
    $media = new Media(['path' => 'a-1200.webp', 'width' => 300, 'sizes' => [150 => 'a-150.webp', 400 => 'a-400.webp', 800 => 'a-800.webp', 1200 => 'a-1200.webp']]);

    expect($media->srcset())->toContain('150w')->toContain('300w')->not->toContain('800w');
});

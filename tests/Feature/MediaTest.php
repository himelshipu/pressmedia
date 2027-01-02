<?php

declare(strict_types=1);

use App\Events\MediaUploaded;
use App\Listeners\GenerateImageSizes;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
});

function widthOf(string $path): int
{
    return getimagesizefromstring(Storage::disk('public')->get($path))[0];
}

it('stores a 1200px WebP and makes three smaller sizes', function () {
    $response = $this->postJson('/admin/media', ['file' => UploadedFile::fake()->image('a.jpg', 2000, 1000), 'alt' => 'নদী'])
        ->assertCreated()->assertJsonStructure(['id', 'url', 'thumb', 'alt']);

    $media = Media::query()->findOrFail($response->json('id'));

    expect([$media->width, $media->height])->toBe([1200, 600])
        ->and(array_keys($media->sizes))->toEqualCanonicalizing([1200, 800, 400, 150, Media::SOCIAL])
        ->and(array_map(widthOf(...), [$media->sizes[1200], $media->sizes[800], $media->sizes[400], $media->sizes[150]]))->toBe([1200, 800, 400, 150])
        ->and($media->url(400))->toEndWith('-400.webp')->toStartWith('/storage/')
        ->and(Storage::disk('public')->allFiles())->toHaveCount(5);
});

it('processes pictures through the database queue on shared hosting', function () {
    config(['queue.default' => 'database']);

    $id = $this->postJson('/admin/media', ['file' => UploadedFile::fake()->image('a.png', 900, 900)])->json('id');
    expect(Media::query()->findOrFail($id)->sizes)->toBeNull()
        ->and(DB::table('jobs')->count())->toBe(1);

    $this->artisan('queue:work --stop-when-empty')->assertSuccessful();

    $media = Media::query()->findOrFail($id);
    // Never enlarged: a 900px picture stays 900px wide.
    expect(widthOf($media->sizes[1200]))->toBe(900)->and(widthOf($media->sizes[800]))->toBe(800);
});

it('can run the resize twice without harm', function () {
    $this->postJson('/admin/media', ['file' => UploadedFile::fake()->image('a.jpg', 1300, 800)]);
    $media = Media::query()->firstOrFail();

    app(GenerateImageSizes::class)->handle(new MediaUploaded($media));

    expect(Storage::disk('public')->allFiles())->toHaveCount(5);
});

it('rejects anything that is not an acceptable picture', function (UploadedFile $file) {
    $this->postJson('/admin/media', ['file' => $file])->assertStatus(422);
    expect(Media::query()->count())->toBe(0);
})->with([
    'script' => fn () => UploadedFile::fake()->create('x.php', 5, 'application/x-php'),
    'svg' => fn () => UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>'),
    'too big' => fn () => UploadedFile::fake()->image('a.jpg')->size(6000),
    'too many pixels' => fn () => UploadedFile::fake()->image('a.jpg', 6001, 10),
]);

it('lists pictures without saying who uploaded them', function () {
    $root = User::factory()->superadmin()->create(['name' => 'Hidden Provider']);
    Media::factory()->create(['uploaded_by' => $root->id, 'alt' => 'river']);

    $this->getJson('/admin/media?search=riv')->assertOk()
        ->assertJsonCount(1, 'items')
        ->assertDontSee('Hidden Provider')
        ->assertJsonMissingPath('items.0.uploaded_by');
});

it('changes the description', function () {
    $media = Media::factory()->create();

    $this->patchJson("/admin/media/{$media->id}", ['alt' => 'নতুন'])->assertOk();
    expect($media->fresh()->alt)->toBe('নতুন');
});

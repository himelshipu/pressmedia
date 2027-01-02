<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Models\HomePlacement;
use App\Models\News;
use App\Models\Reporter;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    Storage::fake('local');

    $this->images = sys_get_temp_dir().'/demo-images-'.uniqid();
    mkdir($this->images);
    imagepng(imagecreatetruecolor(1600, 900), $this->images.'/one.png');
    imagepng(imagecreatetruecolor(500, 500), $this->images.'/reporter-1.png');
    config(['pressmedia.demo_images' => $this->images]);
});

afterEach(function () {
    array_map(unlink(...), glob($this->images.'/*') ?: []);
    rmdir($this->images);
});

it('builds the demo newspaper with pictures in every size', function () {
    $user = User::factory()->create();

    $this->seed(DemoSeeder::class);

    $news = News::query()->published()->with(['thumbnail', 'tags', 'body'])->get();
    expect($news)->toHaveCount(40)
        ->and($news->pluck('category_id')->unique()->count())->toBeGreaterThanOrEqual(8)
        ->and($news->where('is_breaking', true))->toHaveCount(3)
        ->and($news->where('is_live', true))->toHaveCount(1)
        ->and($news->first()->thumbnail->sizes)->toHaveKeys([1200, 800, 400, 150])
        ->and($news->every(fn (News $item) => $item->shoulder && $item->sub_title && $item->tags->isNotEmpty()))->toBeTrue()
        ->and(Reporter::query()->count())->toBe(6)
        ->and(Reporter::query()->whereNotNull('photo')->count())->toBe(1)
        ->and(HomePlacement::query()->count())->toBeGreaterThanOrEqual(6)
        ->and(setting('site_name'))->toBe('নমুনা বার্তা')
        ->and(User::query()->pluck('id')->all())->toBe([$user->id]);

    $this->get('/')->assertOk()->assertSee('নমুনা')->assertSee('class="opinions"', false)->assertSee('class="event"', false);
});

it('replaces what it made before and leaves other stories alone', function () {
    $own = News::factory()->published()->create();

    $this->seed(DemoSeeder::class);
    $this->seed(DemoSeeder::class);

    expect(News::withTrashed()->count())->toBe(41)
        ->and(Reporter::query()->count())->toBe(6)
        ->and($own->fresh())->not->toBeNull();
});

it('makes a demo Admin only when a password is given for it', function () {
    Storage::fake('public');

    $this->artisan('db:seed', ['--class' => DemoSeeder::class]);
    expect(User::query()->where('email', DemoSeeder::ADMIN_EMAIL)->exists())->toBeFalse();

    config(['pressmedia.demo.admin_password' => 'a-local-only-password-1']);
    $this->artisan('db:seed', ['--class' => DemoSeeder::class]);

    $admin = User::query()->where('email', DemoSeeder::ADMIN_EMAIL)->sole();
    expect($admin->role)->toBe(Role::Admin)
        ->and(Hash::check('a-local-only-password-1', $admin->password))->toBeTrue()
        ->and(News::query()->where('user_id', $admin->id)->count())->toBeGreaterThan(0);
});

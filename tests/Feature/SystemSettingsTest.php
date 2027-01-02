<?php

declare(strict_types=1);

use App\Models\News;
use App\Models\User;
use App\Support\Package;
use App\Support\Settings;
use App\Support\SiteUpdate;
use Illuminate\Support\Facades\Artisan;

function systemForm(array $changes = []): array
{
    return [
        'home_layout' => 'magazine', 'header_style' => 'centered', 'theme_color' => '#aa0000',
        'package_expires_at' => null, 'user_limit' => 5, 'features' => ['events' => '1'], ...$changes,
    ];
}

it('lets a Superadmin change the site settings', function () {
    $this->actingAs(User::factory()->superadmin()->create())->put('/admin/system/settings', systemForm())->assertRedirect('/admin/system');

    expect(setting('home_layout'))->toBe('magazine')
        ->and(setting('user_limit'))->toBe(5)
        ->and(feature('events'))->toBeTrue()
        ->and(feature('reporters_page'))->toBeFalse();

    News::factory()->published()->create();
    $this->get('/')->assertSee('masthead centered', false)->assertSee('--brand: #aa0000', false);
});

it('hides every system action from others', function (string $method, string $address) {
    $this->actingAs(User::factory()->admin()->create())->call($method, $address)->assertNotFound();
})->with([['PUT', '/admin/system/settings'], ['POST', '/admin/system/update'], ['POST', '/admin/system/clear-cache']]);

it('runs the update without caching the config outside production', function () {
    $ran = [];
    Artisan::shouldReceive('call')->andReturnUsing(function (string $command) use (&$ran) {
        $ran[] = $command;

        return 0;
    });
    Artisan::shouldReceive('output')->andReturn('ok');

    app(SiteUpdate::class)->run();

    expect($ran)->toContain('migrate', 'optimize:clear')->not->toContain('optimize');
});

it('warns after the package ends and stops publishing after the grace days', function () {
    app(Settings::class)->set('package_expires_at', now()->subDays(3)->toDateString());
    $news = News::factory()->create();
    $editor = User::factory()->create();

    expect(app(Package::class)->isExpired())->toBeTrue()->and(app(Package::class)->blocksPublishing())->toBeFalse();
    $this->actingAs($editor)->get('/admin')->assertSee(__('admin.package.expired'))->assertDontSee('Superadmin');

    $this->travel(15)->days();
    $this->put("/admin/news/{$news->id}", [
        'title' => 'T', 'category_id' => $news->category_id, 'body' => '<p>x</p>', 'action' => 'publish',
    ])->assertSessionHasErrors('action');

    expect($news->fresh()->state())->toBe('draft');
});

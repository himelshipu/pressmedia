<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function settingsForm(array $changes = []): array
{
    return ['site_name' => 'Daily Test', 'menu' => [], ...$changes];
}

it('is for Admins only and never shows a hidden account', function () {
    User::factory()->superadmin()->create(['name' => 'Hidden Person', 'email' => 'hidden@example.com']);

    $this->actingAs(User::factory()->onlineHead()->create())->get('/admin/settings')->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->get('/admin/settings')->assertOk()
        ->assertDontSee('Hidden Person')->assertDontSee('hidden@example.com');
});

it('saves identity, logo, icon and footer, and never a system setting', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->admin()->create())->put('/admin/settings', settingsForm([
        'footer_text' => 'About the paper', 'home_layout' => 'modern',
        'logo' => UploadedFile::fake()->image('l.png', 600, 200), 'favicon' => UploadedFile::fake()->image('i.png', 300, 300),
    ]))->assertRedirect('/admin/settings');

    expect(setting('site_name'))->toBe('Daily Test')->and(setting('home_layout'))->toBe('classic');
    Storage::disk('public')->assertExists([setting('logo'), setting('favicon')]);

    News::factory()->published()->create();
    $this->get('/')->assertSee('About the paper')->assertSee('rel="icon"', false);

    $old = setting('logo');
    $this->put('/admin/settings', settingsForm(['remove_logo' => '1']));
    Storage::disk('public')->assertMissing($old);
});

it('builds the public menu from the chosen rows', function () {
    $shown = Category::factory()->create(['name' => 'Shown one']);
    Category::factory()->create(['name' => 'Left out']);
    News::factory()->published()->create(['category_id' => $shown->id]);

    $this->actingAs(User::factory()->admin()->create())->put('/admin/settings', settingsForm(['menu' => [
        ['type' => 'link', 'label' => 'Our video', 'url' => 'https://example.com/v'],
        ['type' => 'category', 'id' => $shown->id],
        ['type' => 'category', 'id' => ''],
    ]]))->assertSessionHasNoErrors();

    expect(setting('menu'))->toHaveCount(2);
    $this->get('/')->assertSee('https://example.com/v')->assertSee('Shown one')->assertDontSee('Left out');
});

it('refuses a link that is not a web address', function (string $url) {
    $this->actingAs(User::factory()->admin()->create())
        ->put('/admin/settings', settingsForm(['menu' => [['type' => 'link', 'label' => 'x', 'url' => $url]]]))
        ->assertSessionHasErrors('menu.0.url');
})->with(['javascript:alert(1)', '//evil.example']);

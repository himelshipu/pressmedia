<?php

declare(strict_types=1);

use App\Models\News;
use App\Models\Photocard;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    app(Settings::class)->set('features', ['photocard' => true]);
    $this->news = News::factory()->published()->create(['title' => 'Card story']);
    $this->actingAs(User::factory()->create());
});

it('shows the designer and keeps a 1080px card', function () {
    $this->get("/admin/photocards/{$this->news->id}/create")->assertOk()->assertSee('Card story');

    $this->postJson("/admin/photocards/{$this->news->id}", ['file' => UploadedFile::fake()->image('c.png', 1080, 1080), 'template' => 'headline'])
        ->assertCreated();

    $card = Photocard::query()->sole();
    Storage::disk('public')->assertExists($card->image);
    $this->get('/admin/photocards')->assertSee($card->url());

    $this->delete("/admin/photocards/{$card->id}")->assertRedirect();
    Storage::disk('public')->assertMissing($card->image);
});

it('refuses other files', function (UploadedFile $file) {
    $this->postJson("/admin/photocards/{$this->news->id}", ['file' => $file, 'template' => 'photo'])->assertStatus(422);
})->with([
    'a small picture' => fn () => UploadedFile::fake()->image('c.png', 300, 300),
    'a script' => fn () => UploadedFile::fake()->create('c.php', 5),
]);

it('is closed while the feature is off and hides the provider', function () {
    User::factory()->superadmin()->create(['name' => 'Hidden Person']);
    $this->get('/admin/photocards')->assertOk()->assertDontSee('Hidden Person');

    app(Settings::class)->set('features', ['photocard' => false]);
    $this->get('/admin/photocards')->assertNotFound();
});

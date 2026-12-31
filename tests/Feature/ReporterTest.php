<?php

declare(strict_types=1);

use App\Models\Reporter;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->onlineHead()->create());
});

it('creates a reporter with a square WebP photo', function () {
    $this->post('/admin/reporters', [
        'name' => 'রাকিব হাসান', 'is_active' => '1',
        'photo' => UploadedFile::fake()->image('me.jpg', 900, 600),
    ])->assertRedirect(route('admin.reporters.index'));

    $reporter = Reporter::query()->firstOrFail();
    expect($reporter->slug)->toBe('রাকিব-হাসান')->and($reporter->photo)->toEndWith('.webp');

    $size = getimagesizefromstring(Storage::disk('public')->get($reporter->photo));
    expect([$size[0], $size[1], $size['mime']])->toBe([400, 400, 'image/webp']);
});

it('replaces and removes the old photo file', function () {
    $this->post('/admin/reporters', ['name' => 'A', 'photo' => UploadedFile::fake()->image('a.jpg', 500, 500)]);
    $reporter = Reporter::query()->firstOrFail();
    $first = $reporter->photo;

    $this->put("/admin/reporters/{$reporter->id}", ['name' => 'A', 'remove_photo' => '1'])->assertRedirect();

    Storage::disk('public')->assertMissing($first);
    expect($reporter->fresh()->photo)->toBeNull();
});

it('accepts pictures only', function () {
    $this->post('/admin/reporters', ['name' => 'A', 'photo' => UploadedFile::fake()->create('x.php', 10, 'application/x-php')])
        ->assertSessionHasErrors('photo');
    $this->post('/admin/reporters', ['name' => 'A', 'facebook' => 'javascript:alert(1)'])->assertSessionHasErrors('facebook');
});

it('keeps slugs unique and deletes', function () {
    Reporter::factory()->create(['slug' => 'rakib']);
    $this->post('/admin/reporters', ['name' => 'Rakib']);
    $second = Reporter::query()->latest('id')->firstOrFail();

    expect($second->slug)->toBe('rakib-2');
    $this->delete("/admin/reporters/{$second->id}")->assertRedirect();
    expect($second->fresh())->toBeNull();
});

it('is closed to sub-editors', function () {
    $this->actingAs(User::factory()->create())->get('/admin/reporters')->assertForbidden();
});

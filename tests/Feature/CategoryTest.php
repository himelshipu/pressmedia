<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\Tag;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->onlineHead()->create());
});

it('creates a category and a sub-category at the end of their level', function () {
    Category::factory()->create(['sort_order' => 4]);

    $this->post('/admin/categories', ['name' => 'খেলা', 'slug' => 'sports', 'is_active' => '1'])->assertRedirect();
    $parent = Category::query()->where('slug', 'sports')->firstOrFail();
    $this->post('/admin/categories', ['name' => 'ক্রিকেট', 'slug' => 'cricket', 'parent_id' => $parent->id])->assertRedirect();

    expect($parent->sort_order)->toBe(5)
        ->and($parent->children()->pluck('slug')->all())->toBe(['cricket'])
        ->and(Category::options()[$parent->children()->first()->id])->toBe('— ক্রিকেট');
});

it('rejects bad and reserved slugs', function (string $slug) {
    $this->post('/admin/categories', ['name' => 'x', 'slug' => $slug])->assertSessionHasErrors('slug');
})->with(['খেলা', 'Has Space', 'admin', 'install', 'search']);

it('keeps the tree at two levels', function () {
    $parent = Category::factory()->create();
    $child = Category::factory()->create(['parent_id' => $parent->id]);
    $other = Category::factory()->create();

    $this->post('/admin/categories', ['name' => 'x', 'slug' => 'x', 'parent_id' => $child->id])->assertSessionHasErrors('parent_id');
    $this->put("/admin/categories/{$parent->id}", ['name' => 'x', 'slug' => 'x', 'parent_id' => $other->id])->assertSessionHasErrors('parent_id');
});

it('reorders siblings only', function () {
    [$a, $b] = Category::factory()->count(2)->create();
    $child = Category::factory()->create(['parent_id' => $a->id]);

    $this->postJson('/admin/categories/reorder', ['ids' => [$b->id, $a->id]])->assertOk();
    expect(Category::tree()->pluck('id')->all())->toBe([$b->id, $a->id]);

    $this->postJson('/admin/categories/reorder', ['ids' => [$a->id, $child->id]])->assertStatus(422);
});

it('will not delete a category that has sub-categories', function () {
    $parent = Category::factory()->create();
    Category::factory()->create(['parent_id' => $parent->id]);

    $this->delete("/admin/categories/{$parent->id}")->assertSessionHas('error');
    expect($parent->fresh())->not->toBeNull();
});

it('adds, renames and deletes tags, keeping Bangla slugs unique', function () {
    $this->post('/admin/tags', ['name' => 'তৈরি  পোশাক'])->assertRedirect();
    $tag = Tag::query()->firstOrFail();
    expect($tag->slug)->toBe('তৈরি-পোশাক')
        ->and(Tag::named('তৈরি পোশাক!')->slug)->toBe('তৈরি-পোশাক-2');

    $this->put("/admin/tags/{$tag->id}", ['name' => 'রপ্তানি'])->assertRedirect();
    $this->getJson('/admin/tag-suggestions?q=রপ্ত')->assertExactJson(['রপ্তানি']);
    $this->delete("/admin/tags/{$tag->id}");
    expect(Tag::query()->count())->toBe(1);
});

it('is closed to sub-editors', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/admin/categories')->assertForbidden();
    $this->post('/admin/categories', ['name' => 'x', 'slug' => 'x'])->assertForbidden();
    $this->get('/admin/tags')->assertForbidden();
});

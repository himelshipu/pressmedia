<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\GalleryType;
use App\Models\Category;
use App\Models\Page;
use Illuminate\Database\Eloquent\Relations\Relation;

/**
 * The public menu. What the Admin arranged in Settings; without that, every
 * top category. Entries whose target is hidden or gone are left out.
 *
 * @phpstan-type Entry array{id: int|null, name: string, url: string, children: list<array{name: string, url: string}>}
 */
class SiteMenu
{
    /**
     * Plain arrays, so the result can be cached.
     *
     * @return list<Entry>
     */
    public function build(): array
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->with(['children' => fn (Relation $query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'slug', 'parent_id'])
            ->keyBy('id');

        $entry = fn (Category $category): array => [
            'id' => $category->id,
            'name' => $category->name,
            'url' => route('category', $category->slug, false),
            'children' => array_values($category->children->map(fn (Category $child): array => [
                'name' => $child->name,
                'url' => route('category', $child->slug, false),
            ])->all()),
        ];

        /** @var list<array{type: string, id?: int|string, label?: string, url?: string}> $chosen */
        $chosen = (array) setting('menu', []);

        if ($chosen === []) {
            $menu = array_values($categories->whereNull('parent_id')->map($entry)->all());

            foreach (GalleryType::cases() as $type) {
                if ($type->enabled()) {
                    $menu[] = ['id' => null, 'name' => (string) __('site.'.$type->route(), [], 'bn'), 'url' => route($type->route(), [], false), 'children' => []];
                }
            }

            return $menu;
        }

        $pages = Page::query()->filled()->get(['id', 'title', 'slug'])->keyBy('id');
        $menu = [];

        foreach ($chosen as $item) {
            $id = (int) ($item['id'] ?? 0);

            if ($item['type'] === 'category' && $categories->has($id)) {
                $menu[] = $entry($categories[$id]);
            } elseif ($item['type'] === 'page' && $pages->has($id)) {
                $menu[] = ['id' => null, 'name' => $pages[$id]->title, 'url' => route('page', $pages[$id]->slug, false), 'children' => []];
            } elseif ($item['type'] === 'link') {
                $menu[] = ['id' => null, 'name' => (string) ($item['label'] ?? ''), 'url' => (string) ($item['url'] ?? ''), 'children' => []];
            }
        }

        return $menu;
    }
}

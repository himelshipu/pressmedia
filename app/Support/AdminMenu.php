<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * The admin sidebar. An entry appears when its page exists, its feature is on
 * and the user may open it. Modules add their own entries with add().
 *
 * @phpstan-type Item array{
 *     label: string,
 *     route: string,
 *     icon: string,
 *     ability?: string,
 *     model?: class-string,
 *     feature?: string,
 * }
 */
class AdminMenu
{
    /** @var list<Item> */
    private array $items = [
        ['label' => 'admin.menu.dashboard', 'route' => 'admin.dashboard', 'icon' => 'home'],
        ['label' => 'admin.menu.news', 'route' => 'admin.news.index', 'icon' => 'news', 'ability' => 'news.view'],
        ['label' => 'admin.menu.photocards', 'route' => 'admin.photocards.index', 'icon' => 'image', 'ability' => 'photocards.create', 'feature' => 'photocard'],
        ['label' => 'admin.menu.galleries', 'route' => 'admin.galleries.index', 'icon' => 'image', 'ability' => 'news.write', 'feature' => 'video|photos'],
        ['label' => 'admin.menu.homepage', 'route' => 'admin.homepage.index', 'icon' => 'layout', 'ability' => 'homepage.manage'],
        ['label' => 'admin.menu.categories', 'route' => 'admin.categories.index', 'icon' => 'folder', 'ability' => 'categories.manage'],
        ['label' => 'admin.menu.events', 'route' => 'admin.events.index', 'icon' => 'calendar', 'ability' => 'events.manage', 'feature' => 'events'],
        ['label' => 'admin.menu.reporters', 'route' => 'admin.reporters.index', 'icon' => 'id', 'ability' => 'reporters.manage'],
        ['label' => 'admin.menu.analytics', 'route' => 'admin.analytics', 'icon' => 'chart', 'ability' => 'analytics.view'],
        ['label' => 'admin.menu.ads', 'route' => 'admin.ads.index', 'icon' => 'megaphone', 'ability' => 'ads.manage'],
        ['label' => 'admin.menu.users', 'route' => 'admin.users.index', 'icon' => 'users', 'ability' => 'viewAny', 'model' => User::class],
        ['label' => 'admin.menu.pages', 'route' => 'admin.pages.index', 'icon' => 'news', 'ability' => 'settings.manage'],
        ['label' => 'admin.menu.settings', 'route' => 'admin.settings.edit', 'icon' => 'cog', 'ability' => 'settings.manage'],
    ];

    /**
     * @param  Item  $item
     */
    public function add(array $item): void
    {
        $this->items[] = $item;
    }

    /**
     * @return list<Item>
     */
    public function for(User $user): array
    {
        return array_values(array_filter($this->items, function (array $item) use ($user): bool {
            if (! Route::has($item['route'])) {
                return false;
            }

            // "a|b" shows the entry while either is on.
            if (isset($item['feature']) && ! array_filter(explode('|', $item['feature']), feature(...))) {
                return false;
            }

            return ! isset($item['ability']) || $user->can($item['ability'], $item['model'] ?? []);
        }));
    }
}

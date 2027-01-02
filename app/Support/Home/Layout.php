<?php

declare(strict_types=1);

namespace App\Support\Home;

use App\Models\HomePlacement;
use App\Models\HomeSection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Stores what the manager screen shows: the order of the sections, which are
 * switched on and what is pinned where.
 */
class Layout
{
    /**
     * @param  list<int>  $order  Section ids, top first.
     * @param  list<int>  $active
     * @param  array<int|string, array<int, array{position: int|string, news_id: int|string, expires_at?: string|null}>>  $pins  by section id
     */
    public function save(array $order, array $active, array $pins): void
    {
        DB::transaction(function () use ($order, $active, $pins): void {
            foreach ($order as $index => $id) {
                HomeSection::query()->whereKey($id)->update(['sort_order' => $index + 1, 'is_active' => in_array($id, $active, true)]);
            }

            // The screen carries every pin of the sections it lists, so they are written afresh.
            HomePlacement::query()->whereIn('home_section_id', $order)->delete();
            $pinned = [];

            foreach ($order as $id) {
                foreach ($pins[$id] ?? [] as $pin) {
                    $news = (int) $pin['news_id'];

                    // A story is pinned in one place at a time.
                    if (isset($pinned[$news])) {
                        continue;
                    }

                    $pinned[$news] = true;
                    HomePlacement::query()->updateOrCreate(
                        ['home_section_id' => $id, 'position' => (int) $pin['position']],
                        ['news_id' => $news, 'expires_at' => empty($pin['expires_at']) ? null : Carbon::parse($pin['expires_at'])->setTimezone((string) config('app.timezone'))],
                    );
                }
            }
        });
    }
}

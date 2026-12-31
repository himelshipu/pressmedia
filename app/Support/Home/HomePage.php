<?php

declare(strict_types=1);

namespace App\Support\Home;

use App\Enums\SectionType;
use App\Models\HomeSection;
use App\Models\News;
use Illuminate\Database\Eloquent\Collection;

/**
 * The homepage as data: each switched-on section with its stories.
 */
class HomePage
{
    /**
     * @return list<array{section: HomeSection, news: Collection<int, News>}>
     */
    public function build(): array
    {
        $sections = HomeSection::query()
            ->with(['category:id,name,slug,is_active', 'category.children:id,name,slug,parent_id,is_active', 'event'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $built = [];
        $led = [];

        foreach ($sections as $section) {
            // What the lead block shows is not repeated further down.
            $exclude = in_array($section->type, [SectionType::Lead, SectionType::Breaking], true) ? [] : $led;
            $news = app($section->type->resolver())->resolve($section, $exclude);

            if ($news->isEmpty()) {
                continue;
            }

            if ($section->type === SectionType::Lead) {
                array_push($led, ...array_map(intval(...), $news->modelKeys()));
            }

            $built[] = ['section' => $section, 'news' => $news];
        }

        return $built !== [] ? $built : $this->fallback();
    }

    /**
     * What a layout draws, top to bottom: the lead block takes the "latest" and
     * "most read" sections after it as its side rail, and neighbouring narrow
     * category blocks share a row.
     *
     * @return list<array{kind: 'lead'|'columns'|'single', blocks: list<array{section: HomeSection, news: Collection<int, News>}>}>
     */
    public function rows(): array
    {
        $rows = [];

        foreach ($this->build() as $block) {
            $section = $block['section'];
            $last = array_key_last($rows);
            $isRail = in_array($section->type, [SectionType::Latest, SectionType::MostRead], true);
            $isColumn = $section->type === SectionType::Category && $section->style === 'list';

            if ($last !== null && (($isRail && $rows[$last]['kind'] === 'lead') || ($isColumn && $rows[$last]['kind'] === 'columns'))) {
                $rows[$last]['blocks'][] = $block;

                continue;
            }

            $kind = match (true) {
                $section->type === SectionType::Lead => 'lead',
                $isColumn => 'columns',
                default => 'single',
            };
            $rows[] = ['kind' => $kind, 'blocks' => [$block]];
        }

        return $rows;
    }

    /**
     * A site with news but no usable section still has a homepage.
     *
     * @return list<array{section: HomeSection, news: Collection<int, News>}>
     */
    private function fallback(): array
    {
        $section = new HomeSection(['type' => SectionType::Latest, 'items' => HomeSection::MAX_ITEMS]);
        $news = News::query()->forList()->limit(HomeSection::MAX_ITEMS)->get();

        return $news->isEmpty() ? [] : [['section' => $section, 'news' => $news]];
    }
}

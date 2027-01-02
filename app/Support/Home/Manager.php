<?php

declare(strict_types=1);

namespace App\Support\Home;

use App\Enums\SectionType;
use App\Models\Gallery;
use App\Models\HomePlacement;
use App\Models\HomeSection;
use App\Models\News;

/**
 * The rows of the manager screen: what each section is, says and has pinned.
 */
class Manager
{
    private const BADGES = [
        'lead' => 'LEAD', 'breaking' => 'BRK', 'latest' => 'NEW', 'most_read' => 'TOP',
        'category' => 'CAT', 'event' => 'EVT', 'video' => 'VID', 'photo' => 'PIC',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function rows(): array
    {
        $sections = HomeSection::query()
            ->with(['category:id,name', 'event', 'placements' => fn ($query) => $query->current()->orderBy('position'),
                'placements.news:id,title,thumbnail_id', 'placements.news.thumbnail:id,path,sizes'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return array_values($sections->toBase()->map(function (HomeSection $section): array {
            $type = $section->type;
            $pins = $section->placements->filter(fn (HomePlacement $pin) => $pin->news !== null)
                ->map(fn (HomePlacement $pin): array => [
                    'position' => $pin->position,
                    'news_id' => $pin->news_id,
                    'title' => $pin->news?->title,
                    'thumb' => $pin->news?->thumbnail?->url(150),
                    'expires_at' => $pin->expires_at?->toIso8601String(),
                ])->values();

            return [
                'id' => $section->id,
                'type' => $type->value,
                'badge' => self::BADGES[$type->value],
                'style' => (string) $section->style,
                'title' => $this->title($section),
                'description' => $this->description($section, $pins->count()),
                'active' => $section->is_active,
                // Galleries are not made of stories, so nothing can be pinned in them.
                'pinnable' => $type->gallery() === null && ! ($type === SectionType::Event && $section->style === 'banner'),
                'items' => $section->items,
                'automatic' => __('homepage.automatic.'.$type->value, ['name' => $section->heading()]),
                'pins' => $pins->all(),
            ];
        })->all());
    }

    private function title(HomeSection $section): string
    {
        $heading = $section->heading();

        return match ($section->type) {
            SectionType::Lead, SectionType::Breaking => $section->type->label(),
            SectionType::Category => $section->style ? $heading.' · '.__('homepage.styles.'.$section->style) : $heading,
            SectionType::Event => __('homepage.event_title').' · '.$heading,
            default => $heading,
        };
    }

    private function description(HomeSection $section, int $pinned): string
    {
        $items = __('homepage.item_count', ['count' => $section->items]);

        $text = match ($section->type) {
            SectionType::Lead => __('homepage.about.lead', ['count' => $section->items - 1]),
            SectionType::Breaking => __('homepage.about.breaking', ['count' => News::query()->published()->where('is_breaking', true)->where('published_at', '>=', now()->subDay())->count()]),
            SectionType::Latest => __('homepage.about.latest').' · '.$items,
            SectionType::MostRead => __('homepage.about.'.($section->style === 'week' ? 'week' : 'day')).' · '.$items,
            SectionType::Category => $section->category?->name.' · '.$items,
            SectionType::Event => $section->event?->starts_at->isFuture()
                ? __('homepage.about.starts', ['date' => $section->event->starts_at->format('j F')])
                : match (true) {
                    $section->event?->state() !== 'ongoing' => __('homepage.about.over'),
                    $section->style === 'banner' => __('homepage.styles.banner'),
                    default => $items,
                },
            SectionType::Video, SectionType::Photo => __('homepage.about.'.$section->type->value, [
                'count' => min($section->items, Gallery::query()->published()->where('type', $section->type->value)->count()),
            ]),
        };

        return $pinned > 0 ? $text.' · '.__('homepage.pinned_count', ['count' => $pinned]) : $text;
    }
}

<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * The places an advert can appear. Each keeps a fixed shape, so the page does
 * not jump when it loads.
 */
enum AdPosition: string
{
    case Header = 'header';
    case HomeTop = 'home_top';
    case HomeSide = 'home_side';
    case CategorySide = 'category_side';
    case ArticleInline = 'article_inline';
    case ArticleSide = 'article_side';

    public function width(): int
    {
        return match ($this) {
            self::Header, self::ArticleInline => 728,
            self::HomeTop => 970,
            default => 300,
        };
    }

    public function height(): int
    {
        return match ($this) {
            self::Header, self::HomeTop => 90,
            self::ArticleInline => 120,
            default => 250,
        };
    }

    public function label(): string
    {
        return __('ads.positions.'.$this->value).' ('.$this->width().' × '.$this->height().')';
    }
}

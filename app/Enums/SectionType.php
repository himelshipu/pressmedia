<?php

declare(strict_types=1);

namespace App\Enums;

use App\Support\Home\Resolvers\BreakingResolver;
use App\Support\Home\Resolvers\CategoryResolver;
use App\Support\Home\Resolvers\EventResolver;
use App\Support\Home\Resolvers\LatestResolver;
use App\Support\Home\Resolvers\LeadResolver;
use App\Support\Home\Resolvers\MostReadResolver;
use App\Support\Home\Resolvers\SectionResolver;

/**
 * Kinds of homepage section. Advert places are fixed by the layouts instead.
 */
enum SectionType: string
{
    case Lead = 'lead';
    case Breaking = 'breaking';
    case Latest = 'latest';
    case MostRead = 'most_read';
    case Category = 'category';
    case Event = 'event';
    case Video = 'video';
    case Photo = 'photo';

    /** The kind of gallery shown, for the sections that show galleries. */
    public function gallery(): ?GalleryType
    {
        return GalleryType::tryFrom($this->value);
    }

    /**
     * @return class-string<SectionResolver>
     */
    public function resolver(): string
    {
        return match ($this) {
            self::Lead => LeadResolver::class,
            self::Breaking => BreakingResolver::class,
            self::Latest => LatestResolver::class,
            self::MostRead => MostReadResolver::class,
            self::Category => CategoryResolver::class,
            self::Event => EventResolver::class,
            // Galleries are not stories; their component finds them.
            self::Video, self::Photo => SectionResolver::class,
        };
    }

    /**
     * Looks a section of this type can take; the first is the default. For
     * "most read" the choice is the period counted.
     *
     * @return list<string>
     */
    public function styles(): array
    {
        return match ($this) {
            self::Category => ['big-left', 'grid', 'list', 'opinion'],
            self::Event => ['banner', 'grid', 'big-left'],
            self::MostRead => ['day', 'week'],
            default => [],
        };
    }

    public function label(): string
    {
        return (string) __('homepage.types.'.$this->value);
    }

    /** Offered when adding a section. */
    public function isAvailable(): bool
    {
        return $this === self::Event ? feature('events') : ($this->gallery()?->enabled() ?? true);
    }
}

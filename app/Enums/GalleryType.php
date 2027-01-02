<?php

declare(strict_types=1);

namespace App\Enums;

enum GalleryType: string
{
    case Video = 'video';
    case Photo = 'photo';

    /** The feature flag that switches this type on. */
    public function feature(): string
    {
        return $this === self::Video ? 'video' : 'photos';
    }

    /** Name of the public list route, and its address. */
    public function route(): string
    {
        return $this === self::Video ? 'videos' : 'photos';
    }

    public function enabled(): bool
    {
        return feature($this->feature());
    }
}

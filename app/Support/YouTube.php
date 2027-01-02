<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Only the video id of a YouTube link is ever stored or printed.
 */
class YouTube
{
    public static function id(string $address): ?string
    {
        $pattern = '~^(?:https?://)?(?:www\.|m\.)?(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#\s]*&)?v=|shorts/|embed/|live/))([A-Za-z0-9_-]{11})(?=$|[?&#/])~';

        return preg_match($pattern, trim($address), $found) === 1 ? $found[1] : null;
    }

    public static function thumbnail(string $id): string
    {
        return "https://i.ytimg.com/vi/{$id}/hqdefault.jpg";
    }
}

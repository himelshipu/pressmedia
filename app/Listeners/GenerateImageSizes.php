<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\MediaUploaded;
use App\Models\Media;
use App\Support\Images;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Makes the smaller copies. File names are derived from the large one, so
 * running twice simply writes the same files again.
 */
class GenerateImageSizes implements ShouldQueue
{
    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(private readonly Images $images)
    {
    }

    public function handle(MediaUploaded $event): void
    {
        $media = $event->media;
        $source = Storage::disk('public')->path($media->path);
        $sizes = [Media::LARGE => $media->path];

        foreach (Media::SMALLER as $width) {
            $path = Str::replaceEnd('-'.Media::LARGE.'.webp', "-{$width}.webp", $media->path);
            $this->images->store($this->images->read($source)->scaleDown(width: $width), $path);
            $sizes[$width] = $path;
        }

        $path = Str::replaceEnd('-'.Media::LARGE.'.webp', '-social.webp', $media->path);
        $this->images->store($this->images->read($source)->cover(1200, 630), $path);
        $sizes[Media::SOCIAL] = $path;

        $media->update(['sizes' => $sizes]);
    }
}

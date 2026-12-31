<?php

declare(strict_types=1);

namespace App\Support;

use App\Events\MediaUploaded;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MediaLibrary
{
    public function __construct(private readonly Images $images)
    {
    }

    /**
     * Keep a WebP copy no wider than 1200px. The original is not stored.
     */
    public function add(UploadedFile $file, ?User $uploader, ?string $alt = null): Media
    {
        $image = $this->images->read($file->getPathname())->scaleDown(width: Media::LARGE, height: 1600);
        $path = 'media/'.now()->format('Y/m').'/'.Str::uuid().'-'.Media::LARGE.'.webp';
        $this->images->store($image, $path);

        $media = Media::query()->create([
            'path' => $path,
            'width' => $image->width(),
            'height' => $image->height(),
            'alt' => $alt,
            'uploaded_by' => $uploader?->getKey(),
        ]);

        MediaUploaded::dispatch($media);

        return $media;
    }
}

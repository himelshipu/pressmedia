<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;

/**
 * Every stored image is re-encoded as WebP, which also drops EXIF data such as
 * the place a photo was taken.
 */
class Images
{
    private const QUALITY = 80;

    /**
     * Validation rules for an uploaded picture.
     *
     * @return list<string>
     */
    public static function rules(): array
    {
        return [
            'file',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:'.(int) config('pressmedia.uploads.max_kilobytes'),
            // Bigger pictures can exhaust PHP's memory while being decoded.
            'dimensions:max_width=6000,max_height=6000',
        ];
    }

    public function read(string $path): ImageInterface
    {
        return ImageManager::usingDriver(Driver::class)->decodePath($path);
    }

    /**
     * Save as WebP on the public disk.
     */
    public function store(ImageInterface $image, string $path): void
    {
        Storage::disk('public')->put($path, $image->encodeUsingFormat(Format::WEBP, quality: self::QUALITY)->toString());
    }

    /**
     * A square portrait, for people.
     */
    public function storeAvatar(string $source, string $directory): string
    {
        $path = $directory.'/'.Str::uuid().'.webp';
        $this->store($this->read($source)->coverDown(400, 400), $path);

        return $path;
    }
}

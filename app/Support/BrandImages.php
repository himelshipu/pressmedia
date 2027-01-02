<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Format;

/**
 * The logo and the browser-tab icon. A new name every time, so no old copy is
 * served from a cache.
 */
class BrandImages
{
    public function __construct(private readonly Images $images, private readonly Settings $settings)
    {
    }

    /**
     * @param  'logo'|'favicon'  $key
     * @param  string|null  $source  The uploaded file; null removes the picture.
     */
    public function replace(string $key, ?string $source): void
    {
        $old = $this->settings->get($key);
        $path = null;

        if ($source !== null && $key === 'logo') {
            $path = 'brand/logo-'.Str::uuid().'.webp';
            // Twice the drawn height, for sharp screens.
            $this->images->store($this->images->read($source)->scaleDown(height: 120), $path);
        } elseif ($source !== null) {
            // PNG, because not every phone accepts a WebP icon.
            $path = 'brand/icon-'.Str::uuid().'.png';
            Storage::disk('public')->put($path, $this->images->read($source)->coverDown(512, 512)->encodeUsingFormat(Format::PNG)->toString());
        }

        $this->settings->set($key, $path);

        if (is_string($old) && $old !== '') {
            Storage::disk('public')->delete($old);
        }
    }
}

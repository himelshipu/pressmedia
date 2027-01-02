<?php

declare(strict_types=1);

namespace App\Support;

use GdImage;
use Illuminate\Support\Facades\Storage;

/**
 * The icon of the admin app on a phone's home screen: the site's favicon, or a
 * plain sheet of paper in the brand colour until one is uploaded.
 */
class AppIcon
{
    /**
     * Changes whenever the picture would, so a phone fetches it again.
     */
    public static function version(): string
    {
        return substr(md5(setting('favicon').'|'.setting('theme_color')), 0, 8);
    }

    /**
     * @param  int<1, max>  $size
     */
    public function png(int $size): string
    {
        $icon = imagecreatetruecolor($size, $size);
        $favicon = setting('favicon');
        $source = is_string($favicon) && $favicon !== '' && Storage::disk('public')->exists($favicon)
            ? imagecreatefromstring((string) Storage::disk('public')->get($favicon))
            : false;

        if ($source instanceof GdImage) {
            // Phones paint transparency black, so put white behind it.
            imagefill($icon, 0, 0, (int) imagecolorallocate($icon, 255, 255, 255));
            imagecopyresampled($icon, $source, 0, 0, 0, 0, $size, $size, imagesx($source), imagesy($source));
        } else {
            $this->drawPaper($icon, $size);
        }

        ob_start();
        imagepng($icon);

        return (string) ob_get_clean();
    }

    private function drawPaper(GdImage $icon, int $size): void
    {
        $hex = ltrim((string) setting('theme_color'), '#');
        [$red, $green, $blue] = preg_match('/^[0-9a-f]{6}$/i', $hex) ? array_map('hexdec', str_split($hex, 2)) : [11, 79, 108];
        $brand = (int) imagecolorallocate($icon, max(0, min(255, (int) $red)), max(0, min(255, (int) $green)), max(0, min(255, (int) $blue)));
        $white = (int) imagecolorallocate($icon, 255, 255, 255);

        $box = function (float $left, float $top, float $right, float $bottom, int $colour) use ($icon, $size) {
            imagefilledrectangle($icon, (int) ($left * $size), (int) ($top * $size), (int) ($right * $size), (int) ($bottom * $size), $colour);
        };

        imagefill($icon, 0, 0, $brand);
        $box(0.24, 0.2, 0.76, 0.8, $white);
        $box(0.31, 0.28, 0.69, 0.36, $brand);

        foreach ([0.44, 0.53, 0.62, 0.71] as $line) {
            $box(0.31, $line, $line > 0.65 ? 0.55 : 0.69, $line + 0.035, $brand);
        }
    }
}

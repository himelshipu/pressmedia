<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Support\AppIcon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * What a phone needs to add the admin to its home screen. Holds nothing about
 * the staff.
 */
class AppManifestController extends FrontController
{
    public function manifest(): JsonResponse
    {
        $icon = fn (int $size) => [
            'src' => route('app.icon', ['size' => $size, 'v' => AppIcon::version()], false),
            'sizes' => "{$size}x{$size}",
            'type' => 'image/png',
        ];

        return response()->json([
            'id' => '/admin',
            'name' => site_name(),
            'short_name' => site_name(),
            'start_url' => '/admin',
            'scope' => '/admin',
            'display' => 'standalone',
            'background_color' => '#ffffff',
            // The dark bar at the top of the admin.
            'theme_color' => '#0e1621',
            'shortcuts' => [['name' => __('news.quick.title'), 'url' => '/admin/quick-post', 'icons' => [$icon(192)]]],
            'icons' => [$icon(192), $icon(512)],
        ], 200, ['Content-Type' => 'application/manifest+json'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function icon(AppIcon $icons, int $size): Response
    {
        return response($icons->png(max(1, $size)), 200, ['Content-Type' => 'image/png']);
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lets Cloudflare keep a public page. Used only on routes without a session,
 * so the response is the same for everyone and carries no cookie.
 */
class CacheAtEdge
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethodCacheable() && in_array($response->getStatusCode(), [200, 301], true)) {
            $response->headers->set('Cache-Control', 'public, max-age=0, s-maxage='.(int) config('pressmedia.cache.edge_seconds'));
        }

        return $response;
    }
}

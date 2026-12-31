<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\Installer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The installer disappears for good once the site is set up.
 */
class EnsureNotInstalled
{
    public function __construct(private readonly Installer $installer)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        abort_if($this->installer->isInstalled(), 404);

        return $next($request);
    }
}

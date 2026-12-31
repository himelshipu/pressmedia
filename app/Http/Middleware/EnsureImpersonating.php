<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\Impersonation;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureImpersonating
{
    public function __construct(private readonly Impersonation $impersonation)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user() !== null && $this->impersonation->active(), 404);

        return $next($request);
    }
}

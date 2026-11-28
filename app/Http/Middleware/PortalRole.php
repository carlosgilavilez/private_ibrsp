<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PortalRole
{
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        abort_unless($request->user()?->hasPortalRole(explode('|', $roles)), 403);

        return $next($request);
    }
}

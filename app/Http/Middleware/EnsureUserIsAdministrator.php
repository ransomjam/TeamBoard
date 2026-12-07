<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Blocks access to administration routes for anyone who is not an administrator.
 */
class EnsureUserIsAdministrator
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdministrator()) {
            abort(Response::HTTP_FORBIDDEN, 'This area is restricted to administrators.');
        }

        return $next($request);
    }
}

<?php

declare(strict_types=1);

namespace App\Shared\Presentation;

use Closure;
use Rocket\Http\Middleware;
use Rocket\Http\Request;
use Rocket\Http\Response;

final class SecurityHeaders implements Middleware
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request)
            ->withHeader('Content-Security-Policy', "default-src 'self'; frame-ancestors 'none'")
            ->withHeader('X-Content-Type-Options', 'nosniff')
            ->withHeader('Referrer-Policy', 'no-referrer');
    }
}

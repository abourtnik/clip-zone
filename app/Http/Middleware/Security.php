<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Security
{
    private const array EXCEPT_IFRAME_ROUTES = [
        'video.embed',
    ];

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'no-referrer-when-downgrade');
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

        if ($request->routeIs(self::EXCEPT_IFRAME_ROUTES)) {
            return $response;
        }

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        return $response;
    }
}

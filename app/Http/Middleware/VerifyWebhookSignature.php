<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyWebhookSignature
{
    public function handle(Request $request, Closure $next, string $provider): Response
    {
        $config = config("webhooks.providers.{$provider}");

        $expected = $config['secret'];

        $received = match ($config['mode']) {
            'header' => (string) $request->header($config['header']),
            'bearer' => $request->bearerToken(),
        };

        $request->headers->set('Accept', 'application/json');

        abort_unless(hash_equals($expected, $received), 403, 'Invalid webhook secret.');

        return $next($request);
    }

    public static function using(string $provider): string
    {
        return static::class.':'.$provider;
    }
}

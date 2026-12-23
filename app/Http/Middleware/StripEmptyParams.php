<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Symfony\Component\HttpFoundation\Response;

class StripEmptyParams
{
    protected array $except = [
        // 'admin/telescope/*'
    ];

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldSkip($request)) {
            return $next($request);
        }

        $query = $request->query();
        $cleanQuery = array_filter($query, fn ($value) => !is_null($value));

        if (count($query) === count($cleanQuery)) {
            return $next($request);
        }

        $queryString = Arr::query($cleanQuery);

        return redirect()->away(
            $request->url().($queryString === '' ? '' : '?'.$queryString)
        );
    }

    private function shouldSkip(Request $request): bool
    {
        return ! $request->isMethodSafe()
            || $request->route()?->isFallback
            || $this->inExceptArray($request);
    }

    /**
     * Determine if the request has a URI that should pass through StripEmptyParams.
     */
    private function inExceptArray(Request $request): bool
    {
        foreach ($this->except as $except) {
            if ($except !== '/') {
                $except = trim($except, '/');
            }

            if ($request->fullUrlIs($except) || $request->is($except)) {
                return true;
            }
        }

        return false;
    }
}

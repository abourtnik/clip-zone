<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class RequirePassword
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Hash::check($request->string('current_password'), auth()->user()->password)) {
            return back()->withErrors([
                'current_password' => __("Current Password doesn't match !"),
            ]);
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAumPcm
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === 'aum' && is_null(auth()->user()->pcm_id)) {
            if (!$request->routeIs('aum.choose-pcm') && !$request->routeIs('aum.store-pcm') && !$request->routeIs('logout')) {
                return redirect()->route('aum.choose-pcm');
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RemoveFbclid
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->query->has('fbclid')) {

            $query = $request->query();

            unset($query['fbclid']);

            $cleanUrl = $request->url();

            if (!empty($query)) {
                $cleanUrl .= '?' . http_build_query($query);
            }

            return redirect($cleanUrl, 301);
        }

        return $next($request);
    }
}




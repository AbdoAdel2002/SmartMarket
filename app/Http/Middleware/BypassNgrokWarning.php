<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BypassNgrokWarning
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Skip ngrok browser warning page for all responses
        $response->headers->set('ngrok-skip-browser-warning', '1');

        return $response;
    }
}

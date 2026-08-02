<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTokenAbility
{
    private const ABILITY_MAP = [
        'products.read' => ['GET'],
        'products.write' => ['POST', 'PUT', 'PATCH', 'DELETE'],
        'orders.read' => ['GET'],
        'orders.write' => ['POST', 'PUT', 'PATCH', 'DELETE'],
        'read' => ['GET'],
        'write' => ['POST', 'PUT', 'PATCH', 'DELETE'],
    ];

    public function handle(Request $request, Closure $next, string ...$abilities): Response
    {
        $token = $request->user()?->currentAccessToken();

        if (! $token) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $allowedAbilities = $token->abilities ?? [];

        if (in_array('*', $allowedAbilities)) {
            return $next($request);
        }

        $method = $request->method();

        foreach ($abilities as $ability) {
            $allowedMethods = self::ABILITY_MAP[$ability] ?? [];

            if (in_array($method, $allowedMethods)) {
                if (in_array($ability, $allowedAbilities)) {
                    return $next($request);
                }
            }
        }

        return response()->json(['error' => 'Forbidden - insufficient permissions'], 403);
    }
}

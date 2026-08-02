<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentBranch
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && method_exists($user, 'isManager') && $user->isManager()) {
            if ($user->branch_id && $user->branch_id !== session('current_branch_id')) {
                session(['current_branch_id' => $user->branch_id]);
            }
        }

        if ($user && method_exists($user, 'isAdmin') && $user->isAdmin()) {
            $requestedBranch = $request->header('X-Branch-ID');
            if ($requestedBranch && is_numeric($requestedBranch) && $requestedBranch > 0) {
                session(['current_branch_id' => (int) $requestedBranch]);
            }
        }

        return $next($request);
    }
}

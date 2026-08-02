<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    protected function currentUser(Request $request): ?User
    {
        $token = $this->extractToken($request);

        if ($token === null) {
            return null;
        }

        return User::query()
            ->where('api_token', $token)
            ->first();
    }

    protected function extractToken(Request $request): ?string
    {
        $authorization = $request->header('Authorization');

        if (
            is_string($authorization) &&
            preg_match('/Bearer\s+(.*)$/i', $authorization, $matches)
        ) {
            return $matches[1];
        }

        $token = $request->input('token');

        return is_string($token) ? $token : null;
    }
}
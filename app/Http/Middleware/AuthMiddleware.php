<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;

class AuthMiddleware
{
    public function handle($request, Closure $next, $role = null)
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Bearer token
        if (!str_starts_with($authHeader, 'Bearer ')) {
            return response()->json(['message' => 'Invalid token format'], 401);
        }

        $token = str_replace('Bearer ', '', $authHeader);
        $decoded = base64_decode($token, true);

        if (!$decoded || !str_contains($decoded, '|')) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        [$userId] = explode('|', $decoded);

        $user = User::find($userId);

        if (!$user) {
            return response()->json(['message' => 'Invalid user'], 401);
        }

        // ROLE CHECK
        if ($role && $user->role !== $role) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // attach user
        $request->attributes->set('user', $user);

        return $next($request);
    }
}

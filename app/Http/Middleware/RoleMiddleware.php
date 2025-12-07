<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        // Ensure user is logged in
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Check if user's role is allowed
        if (!in_array($user->role, $roles)) {
            return response()->json(['error' => 'Forbidden: Insufficient role'], 403);
        }

        return $next($request);
    }
}

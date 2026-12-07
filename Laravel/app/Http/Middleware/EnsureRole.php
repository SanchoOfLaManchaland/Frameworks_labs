<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    // Hierarchy: admin > manager > client
    private const LEVELS = ['client' => 1, 'manager' => 2, 'admin' => 3];

    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // 403: the role of the user is lower than required
        if (!$user || (self::LEVELS[$user->role] ?? 0) < self::LEVELS[$role]) {
            return response()->json(['error' => 'Access denied: insufficient role'], 403);
        }

        return $next($request);
    }
}

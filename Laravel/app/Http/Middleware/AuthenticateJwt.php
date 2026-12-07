<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateJwt
{
    public function __construct(private JwtService $jwt)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        // 401: no token
        if (!$token) {
            return response()->json(['error' => 'Authentication required'], 401, ['WWW-Authenticate' => 'Bearer']);
        }

        // 401: token is invalid or expired, or the user no longer exists
        try {
            $payload = $this->jwt->decode($token);
            $user = User::find($payload->sub);
        } catch (\Throwable) {
            $user = null;
        }

        if (!$user) {
            return response()->json(['error' => 'Invalid or expired token'], 401, ['WWW-Authenticate' => 'Bearer']);
        }

        Auth::setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}

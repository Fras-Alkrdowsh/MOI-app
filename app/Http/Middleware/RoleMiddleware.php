<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage: ->middleware('role:admin') or ->middleware('role:user,admin')
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        try {
            $token = JWTAuth::parseToken();
            $user = $token->authenticate();
        } catch (JWTException $e) {
            return response()->json(['error' => 'Unauthenticated or invalid token'], 401);
        }

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        // إذا تمرر roles كقائمة، تأكد من أن دور المستخدم واحد منهم
        if (! empty($roles) && ! in_array($user->role, $roles)) {
            return response()->json(['error' => 'Forbidden. Insufficient role.'], 403);
        }

        // كل شيء تمام
        return $next($request);
    }
}

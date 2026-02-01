<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class ApiAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check Bearer token exists
        if (!$request->bearerToken()) {
            return response()->json([
                'status' => 0,
                'msg' => 'Bearer token missing'
            ], 401);
        }

        // Check authentication
        if (!Auth::guard('api')->check()) {
            return response()->json([
                'status' => 0,
                'msg' => 'Unauthorized or invalid token'
            ], 401);
        }

        return $next($request);
    }
}

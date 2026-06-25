<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;

class VerifyAuthToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check for access_token in cookie or auth_token in session
        $token = $request->cookie('access_token') ?? session('auth_token');
        // Check if user info is in session OR valid token exists
        if (session()->has('user_id') && $token) {
            $userId = session('user_id');
            // Store user in request globally
            $request->attributes->set('user_id', $userId);
        } else {
            $loginUrl = rtrim(env('ACCOUNT_CENTER_URL', ''), '/');
            return redirect($loginUrl)->with('error', 'Unauthorized. Please login.');
        }

        return $next($request);
    }
}

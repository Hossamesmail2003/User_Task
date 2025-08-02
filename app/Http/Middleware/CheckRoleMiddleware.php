<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

/**
 * Middleware to restrict access to admin users only.
 */
class CheckRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Allow access only for admin users
        if(Auth::user()->role === 'admin'){
            return $next($request);
        }
        
        // Return 403 for non-admin users
        return response()->json([
            'message' => 'Unauthorized'
        ], 403);
    }
}


<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Check_role
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, 
    ...$roles): Response
    {
        if(!$request->user() || !in_array($request->user()->role, $roles)){
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized - Access Denied'
            ], 403);
        }
        return $next($request);
    }
}

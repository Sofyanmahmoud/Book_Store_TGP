<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if($request->user()->type == 'customer'){
            return $next($request);
        }
        return response()->json([
            'message'=>'you are not a customer'
        ],401);
    }
}

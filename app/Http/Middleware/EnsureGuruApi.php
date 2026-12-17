<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGuruApi
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
public function handle(Request $request, Closure $next): Response
{
    if (!$request->user() || $request->user()->role !== 'guru') {
        return response()->json([
            'success' => false,
            'message' => 'Akses ditolak. Khusus Guru.'
        ], 403);
    }

    return $next($request);
}
}

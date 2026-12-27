<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureSiswaApi
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'siswa') {
            return response()->json([
                'message' => 'Akses ditolak. Endpoint ini khusus Siswa.'
            ], 403);
        }

        return $next($request);
    }
}

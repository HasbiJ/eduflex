<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsSiswa
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'siswa') {
            abort(403, 'Akses ditolak. Halaman ini khusus Siswa.');
        }

        return $next($request);
    }
}
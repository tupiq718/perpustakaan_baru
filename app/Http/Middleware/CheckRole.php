<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
public function handle(Request $request, Closure $next, ...$roles)
{
    // Cek apakah role user saat ini ada di dalam daftar $roles (admin/petugas)
    if (in_array($request->user()->role, $roles)) {
        return $next($request);
    }

    return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses.');
}
}
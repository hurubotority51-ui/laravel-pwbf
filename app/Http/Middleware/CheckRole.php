<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userRole = session('userrole_name'); // atau strtolower jika perlu

        // Jika role user ada di daftar roles yang diizinkan
        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // Jika tidak punya akses
        return redirect('/home')->with('error', 'Akses ditolak. Role Anda tidak diizinkan.');
    }
}

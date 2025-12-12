<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class isAdministrator
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
public function handle($request, Closure $next)
{
    // Jika belum login
    if (!auth()->check()) {
        return redirect('/login');
    }

    // Ambil role dari session yang sudah diset saat login
    $role = session('role_name');

    // Pastikan lowercase biar tidak bentrok
    if (strtolower($role) !== 'administrator') {
        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }

    return $next($request);
}

}

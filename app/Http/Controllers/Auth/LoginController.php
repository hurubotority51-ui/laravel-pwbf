<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

   public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {

        $user = Auth::user();

        // ambil data role_user
        $roleUser = $user->roles->first();

        if (!$roleUser) {
            return back()->withErrors(['role' => 'User belum memiliki role di tabel role_user']);
        }

        if (!$roleUser->role) {
            return back()->withErrors(['role' => 'Role dengan idrole '.$roleUser->idrole.' tidak ditemukan di tabel role']);
        }

        // ambil nama rolenya
        $roleName = strtolower($roleUser->role->nama_role);

        // ✅ simpan ke session
        session([
            'userrole_id'   => $roleUser->idrole,
            'userrole_name' => $roleUser->role->nama_role,
        ]);

        // routing berdasarkan role
        switch ($roleName) {

            case 'administrator':
                return redirect('/administrator/dashboard');

            case 'dokter':
                return redirect('/dokter/dashboard');

            case 'perawat':
                return redirect('/perawat/dashboard');

            case 'resepsionis':
                return redirect('/resepsionis/dashboard');

            default:
                return redirect('/home');
        }
    }

    return back()->withErrors([
        'loginError' => 'Email atau password salah!'
    ]);
}
}

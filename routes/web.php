<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdministratorController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\PerawatController;
use App\Http\Controllers\ResepsionisController;
use App\Http\Controllers\PemilikController;

// =======================================
// LOGIN CUSTOM
// =======================================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/administrator/JenisHewan', [AdministratorController::class, 'JenisHewan'])->name('administrator.JenisHewan');
// LOGOUT CUSTOM (Fix Error)
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// HAPUS (JANGAN DIPAKAI LAGI)
// Auth::routes();

// =======================================
// ROUTE UMUM
// =======================================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/hallo', function () {
    return 'Selamat datang di Laravel';
});

// =======================================
// ROUTE YANG BUTUH LOGIN
// =======================================
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/about/{nama}', [HomeController::class, 'about']);
    Route::get('/contact', [HomeController::class, 'contact']);
});

// =======================================
// ROUTE KHUSUS ROLE
// =======================================
Route::middleware(['auth', 'role:administrator'])->group(function () {
    Route::get('/administrator/dashboard', [AdministratorController::class, 'dashboard']);
});

Route::middleware(['auth', 'role:dokter'])->group(function () {
    Route::get('/dokter/dashboard', [DokterController::class, 'dashboard']);
});

Route::middleware(['auth', 'role:perawat'])->group(function () {
    Route::get('/perawat/dashboard', [PerawatController::class, 'dashboard']);
});

Route::middleware(['auth', 'role:resepsionis'])->group(function () {
    Route::get('/resepsionis/dashboard', [ResepsionisController::class, 'dashboard']);
});

Route::middleware(['auth', 'role:pemilik'])->group(function () {
    Route::get('/pemilik/dashboard', [PemilikController::class, 'dashboard']);
});

// =======================================
// DEBUG SESSION
// =======================================
Route::get('/debug-user', function () {
    dd([
        'auth_user' => auth()->user(),
        'session_userrole' => session('userrole'),
        'session_userrole_name' => session('userrole_name'),
        'session_all' => session()->all()
    ]);
});

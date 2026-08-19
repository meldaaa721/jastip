<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\JastiperController;
use App\Http\Controllers\PembeliController;

/*
 |--------------------------------------------------------------------------
 | Web Routes (routes/web.php)
 |--------------------------------------------------------------------------
 | This file maps URIs to controller actions or closures. It is the entry
 | point for HTTP web routes (non-API). Major responsibilities:
 | - Public pages (home, landing)
 | - Authentication routes (login/logout) — small inline handler is used
 |   here for development to authenticate against the app_users table.
 | - Dashboard routes (buyer, jastiper, admin) which delegate to controllers.
 |
 | Keep heavy logic inside controllers rather than closures. For production
 | authentication, prefer Laravel's Auth scaffolding or a custom Guard.
 */

// Halaman utama
Route::get('/', function () {
    return view('home');
})->name('home');

// Route Login & Register (Menampilkan Halaman Form Login/Register)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $data = $request->validate([
        'email' => ['required','email'],
        'password' => ['required'],
    ]);

    // Authenticate against local app_users table (keeps project independent from existing users table)
    $user = \Illuminate\Support\Facades\DB::table('app_users')->where('email', $data['email'])->first();
    if ($user && \Illuminate\Support\Facades\Hash::check($data['password'], $user->password)) {
        // set session
        $request->session()->put('app_user_id', $user->id);
        $request->session()->put('app_user_role', $user->role ?? 'buyer');
        $request->session()->regenerate();
        return redirect()->intended(route('pembeli.dashboard'));
    }

    return back()->withErrors(['email' => 'Email atau password salah'])->onlyInput('email');
})->name('login.submit');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Route Pembeli
Route::get('/pembeli/dashboard', [OrderController::class, 'dashboard'])->name('pembeli.dashboard');

Route::get('/pembeli/buat-pesanan', function () {
    return view('pembeli.buat-pesanan');
})->name('pembeli.buat-pesanan');

Route::post('/pembeli/buat-pesanan', [OrderController::class, 'store'])->name('pembeli.pesanan.store');

Route::get('/pembeli/riwayat', [OrderController::class, 'riwayat'])->name('pembeli.riwayat');
Route::get('/pembeli/pembayaran', [OrderController::class, 'pembayaran'])->name('pembeli.pembayaran');

// Route Jastiper (Dashboard & Aksi Terima/Tolak Pesanan)
Route::get('/jastiper/dashboard', [OrderController::class, 'jastiperDashboard'])->name('jastiper.dashboard');
Route::post('/jastiper/pesanan/{id}/update', [OrderController::class, 'updateStatus'])->name('jastiper.pesanan.update');

// Route untuk dashboard admin - sebaiknya tambahkan middleware yang memeriksa session('app_user_role') === 'admin'
// Example: ->middleware('ensureAdmin') where ensureAdmin middleware redirects non-admins.
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Logout route (form POST). If your auth scaffolding already provides /logout, this is a safe duplicate for dev.
Route::post('/logout', function (Request $request) {
    // Clear app session login
    $request->session()->forget('app_user_id');
    $request->session()->forget('app_user_role');
    // Also attempt to logout default guard if any
    try { Auth::logout(); } catch (\Throwable $e) {}
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // Jika sudah login, redirect ke dashboard sesuai role
    if (Auth::check()) {
        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::user()->isPetugas()) {
            return redirect()->route('petugas.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }
    // Jika belum login, tampilkan landing page
    return view('landing');
})->name('landing');

// Route untuk halaman about dan contact dari landing page
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::view('/login', 'login')->name('login');
    Route::post('/login/process', [AuthController::class, 'login'])
        ->name('login.process');

    Route::view('/register', 'register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| DASHBOARD ROUTES (ROLE BASED)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // ADMIN
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
    });

    // PETUGAS
    Route::middleware('role:petugas')->group(function () {
        Route::get('/petugas/dashboard', function () {
            return view('petugas.dashboard');
        })->name('petugas.dashboard');
    });

    // USER
    Route::middleware('role:user')->group(function () {
        Route::get('/user/dashboard', function () {
            return view('user.dashboard');
        })->name('user.dashboard');
    });

    /*
    |--------------------------------------------------------------------------
    | BUKU & KATEGORI ROUTES
    |--------------------------------------------------------------------------
    */
    // Create, Edit, Update, Delete hanya untuk Admin & Petugas (HARUS DI ATAS)
    Route::middleware('role:admin,petugas')->group(function () {
        // Buku
        Route::get('/buku/create', [App\Http\Controllers\BukuController::class, 'create'])->name('buku.create');
        Route::post('/buku', [App\Http\Controllers\BukuController::class, 'store'])->name('buku.store');
        Route::get('/buku/{id}/edit', [App\Http\Controllers\BukuController::class, 'edit'])->name('buku.edit');
        Route::put('/buku/{id}', [App\Http\Controllers\BukuController::class, 'update'])->name('buku.update');
        Route::delete('/buku/{id}', [App\Http\Controllers\BukuController::class, 'destroy'])->name('buku.destroy');
        
        // Kategori
        Route::get('/kategori/create', [App\Http\Controllers\KategoriBukuController::class, 'create'])->name('kategori.create');
        Route::post('/kategori', [App\Http\Controllers\KategoriBukuController::class, 'store'])->name('kategori.store');
        Route::get('/kategori/{id}/edit', [App\Http\Controllers\KategoriBukuController::class, 'edit'])->name('kategori.edit');
        Route::put('/kategori/{id}', [App\Http\Controllers\KategoriBukuController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{id}', [App\Http\Controllers\KategoriBukuController::class, 'destroy'])->name('kategori.destroy');
    });
    
    // View untuk semua user (index & show) - HARUS DI BAWAH
    Route::get('/buku', [App\Http\Controllers\BukuController::class, 'index'])->name('buku.index');
    Route::get('/buku/{id}', [App\Http\Controllers\BukuController::class, 'show'])->name('buku.show');
    Route::get('/kategori', [App\Http\Controllers\KategoriBukuController::class, 'index'])->name('kategori.index');

    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN ROUTES
    |--------------------------------------------------------------------------
    */
    // Semua user bisa lihat dan pinjam buku
    Route::get('/peminjaman', [App\Http\Controllers\PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [App\Http\Controllers\PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [App\Http\Controllers\PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{id}/bukti', [App\Http\Controllers\PeminjamanController::class, 'bukti'])->name('peminjaman.bukti');
    Route::post('/peminjaman/{id}/ajukan-pengembalian', [App\Http\Controllers\PeminjamanController::class, 'ajukanPengembalian'])->name('peminjaman.ajukan-pengembalian');
    
    // Admin & Petugas bisa konfirmasi, tolak, kembalikan dan hapus
    Route::middleware('role:admin,petugas')->group(function () {
        Route::post('/peminjaman/{id}/konfirmasi', [App\Http\Controllers\PeminjamanController::class, 'konfirmasi'])->name('peminjaman.konfirmasi');
        Route::post('/peminjaman/{id}/tolak', [App\Http\Controllers\PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
        Route::post('/peminjaman/{id}/kembalikan', [App\Http\Controllers\PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
        Route::delete('/peminjaman/{id}', [App\Http\Controllers\PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    });
    
    /*
    |--------------------------------------------------------------------------
    | ULASAN ROUTES
    |--------------------------------------------------------------------------
    */
    // Semua user bisa lihat dan buat ulasan
    Route::get('/ulasan', [App\Http\Controllers\UlasanController::class, 'index'])->name('ulasan.index');
    Route::get('/ulasan/create', [App\Http\Controllers\UlasanController::class, 'create'])->name('ulasan.create');
    Route::post('/ulasan', [App\Http\Controllers\UlasanController::class, 'store'])->name('ulasan.store');
    Route::get('/ulasan/{id}', [App\Http\Controllers\UlasanController::class, 'show'])->name('ulasan.show');
    
    // Edit dan hapus ulasan (user pemilik atau admin/petugas)
    Route::get('/ulasan/{id}/edit', [App\Http\Controllers\UlasanController::class, 'edit'])->name('ulasan.edit');
    Route::put('/ulasan/{id}', [App\Http\Controllers\UlasanController::class, 'update'])->name('ulasan.update');
    Route::delete('/ulasan/{id}', [App\Http\Controllers\UlasanController::class, 'destroy'])->name('ulasan.destroy');
    /*
    |--------------------------------------------------------------------------
    | LAPORAN ROUTES (Admin & Petugas)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/laporan', [App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [App\Http\Controllers\LaporanController::class, 'export'])->name('laporan.export');
    });
    
    /*
    |--------------------------------------------------------------------------
    | USER & PETUGAS MANAGEMENT
    |--------------------------------------------------------------------------
    */
    // Admin: Full Access (User & Petugas)
    Route::middleware('role:admin')->group(function () {
        // Kelola User
        Route::get('/admin/users', [App\Http\Controllers\UserController::class, 'indexUser'])->name('admin.users.index');
        Route::delete('/admin/users/{id}', [App\Http\Controllers\UserController::class, 'destroyUser'])->name('admin.users.destroy');
        
        // Kelola Petugas
        Route::get('/admin/petugas', [App\Http\Controllers\UserController::class, 'indexPetugas'])->name('admin.petugas.index');
        Route::get('/admin/petugas/create', [App\Http\Controllers\UserController::class, 'createPetugas'])->name('admin.petugas.create');
        Route::post('/admin/petugas', [App\Http\Controllers\UserController::class, 'storePetugas'])->name('admin.petugas.store');
        Route::get('/admin/petugas/{id}/edit', [App\Http\Controllers\UserController::class, 'editPetugas'])->name('admin.petugas.edit');
        Route::put('/admin/petugas/{id}', [App\Http\Controllers\UserController::class, 'updatePetugas'])->name('admin.petugas.update');
        Route::delete('/admin/petugas/{id}', [App\Http\Controllers\UserController::class, 'destroyPetugas'])->name('admin.petugas.destroy');
    });
    
    // Petugas: View Only Access (Kelola Petugas)
    Route::middleware('role:petugas')->group(function () {
        Route::get('/petugas/kelola-petugas', [App\Http\Controllers\UserController::class, 'indexPetugas'])->name('petugas.petugas.index');
    });
});
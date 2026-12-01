<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KelasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return redirect()->route(
        auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard'
    );
})->name('home');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Profil (semua pengguna yang sudah login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Dashboard (dilindungi login + role)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::patch('/admin/peminjaman/{peminjaman}', [PeminjamanController::class, 'updateStatus'])->name('admin.peminjaman.update');
    Route::resource('admin/kelas', KelasController::class)
        ->names('admin.kelas')
        ->parameters(['kelas' => 'kelas']);
    Route::get('/admin/peminjaman/{peminjaman}/cetak', [PeminjamanController::class, 'cetakPdf'])
        ->name('admin.peminjaman.cetak');
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'user'])
        ->name('user.dashboard');

    Route::get('/reservasi/{kelas}/buat-laporan', [PeminjamanController::class, 'create'])
        ->name('peminjaman.create');

    Route::post('/reservasi/{kelas}', [PeminjamanController::class, 'store'])
        ->name('peminjaman.store');
    Route::patch('/peminjaman/{peminjaman}/batal', [PeminjamanController::class, 'batalkan'])
        ->name('mahasiswa.peminjaman.batal');
    Route::get('/peminjaman/{peminjaman}/cetak', [PeminjamanController::class, 'cetakPdf'])
        ->name('peminjaman.cetak');
});

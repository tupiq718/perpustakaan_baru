<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\PetugasController;


Route::get('/', function () {
    return redirect()->route('login');
});
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::middleware(['role:administrator'])->group(function () {
        Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
        Route::post('/petugas', [PetugasController::class, 'store'])->name('petugas.store');
        Route::put('/petugas/{id}', [PetugasController::class, 'update'])->name('petugas.update');
        Route::delete('/petugas/{id}', [PetugasController::class, 'destroy'])->name('petugas.destroy');
    });
    Route::middleware(['role:administrator,petugas'])->group(function () {
        Route::resource('buku', BukuController::class);
        Route::resource('kategori', KategoriController::class);
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::post('/peminjaman/kembalikan/{id}', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

        Route::post('/ulasan/balas/{id}', [UlasanController::class, 'balas'])->name('ulasan.balas');
    });
    Route::middleware(['role:peminjam'])->group(function () {
        Route::post('/riwayat-saya/ajukan/{id}', [PeminjamanController::class, 'ajukanPengembalian'])->name('peminjam.ajukan');
        Route::get('/daftar-buku', [PeminjamanController::class, 'daftarBuku'])->name('peminjam.daftar');
        Route::get('/daftar-buku/{id}', [PeminjamanController::class, 'show'])->name('peminjam.detail');
        Route::post('/peminjaman/pinjam', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('/riwayat-saya', [PeminjamanController::class, 'riwayatSaya'])->name('peminjam.riwayat');
        Route::post('/riwayat-saya/ajukan/{id}', [PeminjamanController::class, 'ajukanPengembalian'])->name('peminjam.ajukan');
        Route::get('/koleksi', [KoleksiController::class, 'index'])->name('koleksi.index');
        Route::post('/koleksi', [KoleksiController::class, 'store'])->name('koleksi.store');
        Route::delete('/koleksi/{id}', [KoleksiController::class, 'destroy'])->name('koleksi.destroy');
        Route::post('/ulasan/tambah', [UlasanController::class, 'store'])->name('ulasan.store');
    });
});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use  App\Http\Controllers\Admincontroller;
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\User\BukuController as UserBukuController;
use App\Http\Controllers\User\PeminjamanController;
use App\Http\Controllers\Admin\BukuController as AdminBukuController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\dashboardController;

// Route Auth
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Dashboard berdasarkan Role
Route::middleware('auth')->group(function () {
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [dashboardController::class, 'adminDashboard'])->name('admin.dashboard');
        Route::get('/admin/admin/create', [Admincontroller::class, 'create'])->name('admin.admin.create');
        Route::post('/admin/admin', [Admincontroller::class, 'store'])->name('admin.admin.store');
        Route::get('/admin/anggota', [Admincontroller::class, 'anggota'])->name('admin.anggota.index');
        Route::get('/admin/pengumuman', [Admincontroller::class, 'pengumuman'])->name('admin.pengumuman.index');
        Route::get('/admin/pengumuman/create', [Admincontroller::class, 'createPengumuman'])->name('admin.pengumuman.create');
        Route::post('/admin/pengumuman', [Admincontroller::class, 'simpanPengumuman'])->name('admin.pengumuman.store');
        Route::get('/admin/pengumuman/{pengumuman}/edit', [Admincontroller::class, 'editPengumuman'])->name('admin.pengumuman.edit');
        Route::put('/admin/pengumuman/{pengumuman}', [Admincontroller::class, 'updatePengumuman'])->name('admin.pengumuman.update');
        Route::delete('/admin/pengumuman/{pengumuman}', [Admincontroller::class, 'hapusPengumuman'])->name('admin.pengumuman.destroy');
        Route::get('/book', [AdminBukuController::class, 'index'])->name('book');
        Route::get('/book/create', [AdminBukuController::class, 'create'])->name('book.create');
        Route::post('/book', [AdminBukuController::class, 'store'])->name('book.store');
        Route::get('/book/{buku}/edit', [AdminBukuController::class, 'edit'])->name('book.edit');
        Route::put('/book/{buku}', [AdminBukuController::class, 'update'])->name('book.update');
        Route::delete('/book/{buku}', [AdminBukuController::class, 'destroy'])->name('book.destroy');

        Route::get('/admin/peminjaman', [AdminPeminjamanController::class, 'index'])->name('admin.peminjaman.index');
        Route::get('/admin/peminjaman/create', [AdminPeminjamanController::class, 'create'])->name('admin.peminjaman.create');
        Route::post('/admin/peminjaman', [AdminPeminjamanController::class, 'store'])->name('admin.peminjaman.store');
        Route::get('/admin/peminjaman/{peminjaman}', [AdminPeminjamanController::class, 'show'])->name('admin.peminjaman.show');
        Route::patch('/admin/peminjaman/{peminjaman}/approve', [AdminPeminjamanController::class, 'approve'])->name('admin.peminjaman.approve');
        Route::patch('/admin/peminjaman/{peminjaman}/reject', [AdminPeminjamanController::class, 'reject'])->name('admin.peminjaman.reject');
        Route::patch('/admin/peminjaman/{peminjaman}/kembalikan', [AdminPeminjamanController::class, 'kembalikan'])->name('admin.peminjaman.kembalikan');
        Route::get('/admin/denda', [AdminPeminjamanController::class, 'denda'])->name('denda.denda');

    });
    Route::get('/account', [AuthController::class, 'showAccount'])->name('auth.akun');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('auth.akun.update');

    Route::middleware('role:user')->group(function () {
        Route::get('user/dashboard', [dashboardController::class, 'mainDashboard'])->name('main.dashboard');
        Route::get('user/buku', [dashboardController::class, 'mainDashboard'])->name('main.buku');
        Route::get('user/rak', [dashboardController::class, 'rak'])->name('main.rak');
        Route::get('user/kategori', [dashboardController::class, 'kategori'])->name('main.kategori');
        Route::get('user/pengumuman', [dashboardController::class, 'pengumuman'])->name('main.pengumuman');
        Route::get('user/riwayat', [dashboardController::class, 'riwayat'])->name('main.riwayat');

        Route::get('user/notification', [dashboardController::class, 'notification'])->name('main.notifi');
         Route::get('/buku/{buku}', [UserBukuController::class, 'show'])->name('buku.show');
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('main.pengajuan');
        Route::get('/denda', [PeminjamanController::class, 'denda'])->name('main.denda');
         Route::post('/pinjam', [PeminjamanController::class, 'pinjam'])->name('pinjam');
        Route::post('/peminjaman/{item}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('kembalikan');


    });
});

Route::get('/', function () {
    return view('auth.login');
});

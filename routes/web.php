<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KaryawanController;
use Illuminate\Support\Facades\Route;


route::get('/', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
route::get('/forgot-password', [AuthController::class, 'forgotPasswordForm'])->name('forgot.password');
route::post('/check-email', [AuthController::class, 'checkEmail'])->name('forgot.check');
route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('forgot.reset');
route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/karyawan/dashboard', [KaryawanController::class, 'dashboard'])->name('karyawan.dashboard');
    Route::get('/karyawan/profile', [KaryawanController::class, 'profile'])->name('karyawan.profile');
    Route::get('/karyawan/absensi', [KaryawanController::class, 'absensi'])->name('karyawan.absensi');
    Route::get('/karyawan/laporan', [KaryawanController::class, 'laporan'])->name('karyawan.laporan');
    Route::get('/karyawan/riwayat', [KaryawanController::class, 'riwayat'])->name('karyawan.riwayat');
    route::get('/karyawan/pengajuan', [KaryawanController::class, 'pengajuan'])->name('karyawan.pengajuan');
});


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    route::get('/admin/data-pengajuan', [AdminController::class, 'dataPengajuan'])->name('admin.dataPengajuan');
    route::get('/admin/data-karyawan', [AdminController::class, 'dataKaryawan'])->name('admin.dataKaryawan');
    route::get('/admin/laporanAbsensi', [AdminController::class, 'laporanAbsensi'])->name('admin.laporanAbsensi');
    route::get('/admin/hariLibur', [AdminController::class, 'hariLibur'])->name('admin.hariLibur');
    route::get('/admin/dataUser', [AdminController::class, 'dataUser'])->name('admin.dataUser');

    route::get('/admin/hariLibur/create', [AdminController::class, 'formHariLibur'])->name('admin.formHariLibur');
    route::get('/admin/hariLibur/edit', [AdminController::class, 'formEditHariLibur'])->name('admin.formEditHariLibur');

    route::get('/admin/karyawan/create', [AdminController::class, 'createKaryawan'])->name('admin.createKaryawan');
    route::get('/admin/karyawan/edit', [AdminController::class, 'editKaryawan'])->name('admin.editKaryawan');
    route::get('/admin/user/create', [AdminController::class, 'createUser'])->name('admin.createUser');
    route::get('/admin/user/edit', [AdminController::class, 'editUser'])->name('admin.editUser');
});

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

    Route::get('/karyawan/absensi', [KaryawanController::class, 'absensi'])->name('karyawan.absensi');
    Route::post('/karyawan/absensi', [KaryawanController::class, 'storeAbsensi'])->name('karyawan.absensi.store');

    Route::get('/karyawan/pengajuan', [KaryawanController::class, 'pengajuan'])->name('karyawan.pengajuan');
    Route::post('/karyawan/pengajuan', [KaryawanController::class, 'storePengajuan'])->name('karyawan.pengajuan.store');

    Route::get('/karyawan/riwayat', [KaryawanController::class, 'riwayat'])->name('karyawan.riwayat');
    Route::get('/karyawan/profile', [KaryawanController::class, 'profile'])->name('karyawan.profile');
    Route::put('/karyawan/update-password', [KaryawanController::class, 'updatePassword'])->name('karyawan.update-password');
    Route::put('/karyawan/profile', [KaryawanController::class, 'updateProfile'])->name('karyawan.profile-update');
});


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    route::get('/admin/data-pengajuan', [AdminController::class, 'dataPengajuan'])->name('admin.dataPengajuan');
    Route::put('/admin/pengajuan/{id}/setujui', [AdminController::class, 'setujuiPengajuan'])->name('admin.pengajuan.setujui');
    Route::put('/admin/pengajuan/{id}/tolak', [AdminController::class, 'tolakPengajuan'])->name('admin.pengajuan.tolak');

    route::get('/admin/laporanAbsensi', [AdminController::class, 'laporanAbsensi'])->name('admin.laporanAbsensi');
    Route::get('/admin/laporan-absensi', [AdminController::class, 'index'])
        ->name('admin.laporan.absensi');
    Route::get('/admin/laporan-absensi/pdf', [AdminController::class, 'exportLaporanAbsensiPdf'])
        ->name('admin.laporan.absensi.pdf');

    route::get('/admin/hariLibur', [AdminController::class, 'hariLibur'])->name('admin.hariLibur');
    route::get('/admin/hariLibur/{id}/edit', [AdminController::class, 'formEditHariLibur'])->name('admin.formEditHariLibur');
    route::get('/admin/hariLibur/create', [AdminController::class, 'formHariLibur'])->name('admin.formHariLibur');
    Route::post('/admin/hariLibur/store', [AdminController::class, 'store'])->name('admin.hariLibur.store');
    Route::put('/admin/hariLibur/{id}', [AdminController::class, 'update'])->name('admin.hariLibur.update');
    Route::delete('/admin/hariLibur/{id}', [AdminController::class, 'destroy'])->name('admin.hariLibur.delete');

    route::get('/admin/data-karyawan', [AdminController::class, 'dataKaryawan'])->name('admin.dataKaryawan');
    route::get('/admin/karyawan/create', [AdminController::class, 'createKaryawan'])->name('admin.createKaryawan');
    Route::post('/admin/karyawan', [AdminController::class, 'storeKaryawan'])->name('admin.karyawan.store');
    route::get('/admin/karyawan/{id}/edit', [AdminController::class, 'editKaryawan'])->name('admin.editKaryawan');
    Route::put('/admin/karyawan/{id}', [AdminController::class, 'updateKaryawan'])->name('admin.karyawan.update');

    route::get('/admin/dataUser', [AdminController::class, 'dataUser'])->name('admin.dataUser');
    route::get('/admin/user/create', [AdminController::class, 'createUser'])->name('admin.createUser');
    Route::post('/admin/user/store', [AdminController::class, 'storeUser'])->name('admin.user.store');
    Route::get('/admin/user/{id}/edit', [AdminController::class, 'editUser'])->name('admin.user.edit');
    Route::put('/admin/user/{id}', [AdminController::class, 'updateUser'])->name('admin.user.update');
});

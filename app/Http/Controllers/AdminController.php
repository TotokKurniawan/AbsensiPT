<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }
    public function dataPengajuan()
    {
        return view('admin.dataPengajuan');
    }
    public function dataKaryawan()
    {
        return view('admin.karyawan.dataKaryawan');
    }
    public function laporanAbsensi()
    {
        return view('admin.laporanAbsensi');
    }
    public function hariLibur()
    {
        return view('admin.hariLibur.dataHariLibur');
    }
    public function dataUser()
    {
        return view('admin.user.dataUser');
    }
    public function formHariLibur()
    {
        return view('admin.hariLibur.create');
    }
    public function formEditHariLibur()
    {
        return view('admin.hariLibur.edit');
    }

    public function createKaryawan()
    {
        return view('admin.karyawan.create');
    }
    public function editKaryawan()
    {
        return view('admin.karyawan.edit');
    }
    public function createUser()
    {
        return view('admin.user.create');
    }
    public function editUser()
    {
        return view('admin.user.edit');
    }
}

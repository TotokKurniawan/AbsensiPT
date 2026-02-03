<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function dashboard()
    {
        return view('karyawan.dashboard');
    }
    public function profile()
    {
        return view('karyawan.profile');
    }
    public function absensi()
    {
        return view('karyawan.absensi');
    }
    public function pengajuan()
    {
        return view('karyawan.pengajuan');
    }
    public function riwayat()
    {
        return view('karyawan.riwayatAbsensi');
    }
}

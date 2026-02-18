<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\IzinCuti;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class KaryawanController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        // Antisipasi (biar aman)
        if (!$karyawan) {
            abort(403, 'Data karyawan tidak ditemukan');
        }

        $hadir = Absensi::where('karyawan_id', $karyawan->id)
            ->whereRaw('LOWER(status) IN (?, ?)', ['hadir', 'terlambat'])
            ->count();

        $izin = IzinCuti::where('karyawan_id', $karyawan->id)
            ->whereIn('jenis', ['Izin', 'Sakit'])
            ->where('status', 'Disetujui')
            ->count();

        $alfa = Absensi::where('karyawan_id', $karyawan->id)
            ->whereRaw('LOWER(status) = ?', ['alfa'])
            ->count();

        $cuti = IzinCuti::where('karyawan_id', $karyawan->id)
            ->where('jenis', 'Cuti')
            ->count();

        // Aktivitas terbaru (timeline)
        $aktivitas = Absensi::where('karyawan_id', $karyawan->id)
            ->latest('tanggal')
            ->take(5)
            ->get();

        return view('karyawan.dashboard', compact(
            'hadir',
            'izin',
            'alfa',
            'cuti',
            'aktivitas'
        ));
    }
    public function absensi()
    {
        $absensiHariIni = Absensi::where('karyawan_id', Auth::user()->karyawan->id)
            ->whereDate('tanggal', Carbon::today())
            ->first();
        $absensiPulangHariIni = $absensiHariIni && !empty($absensiHariIni->jam_pulang);

        return view('karyawan.absensi', compact('absensiHariIni', 'absensiPulangHariIni'));
    }
    public function storeAbsensi(Request $request)
    {
        $request->validate([
            'type' => 'required|in:masuk,pulang'
        ]);

        $user = Auth::user();
        $karyawan = $user->karyawan;

        $hariIni = Carbon::today();
        $sekarang = Carbon::now();

        $absensi = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal', $hariIni)
            ->first();

        if ($request->type === 'masuk') {

            if ($absensi) {
                return back()->with('error', 'Anda sudah absen masuk hari ini.');
            }

            Absensi::create([
                'karyawan_id' => $karyawan->id,
                'tanggal'     => $hariIni,
                'jam_masuk'   => $sekarang->format('H:i:s'),
                'status'      => $sekarang->gt(Carbon::createFromTime(8, 15))
                    ? 'Terlambat'
                    : 'Hadir'
            ]);

            return back()->with('success', 'Absen masuk berhasil.');
        }

        if ($request->type === 'pulang') {

            if (!$absensi) {
                return back()->with('error', 'Anda belum absen masuk hari ini.');
            }

            if ($absensi->jam_pulang) {
                return back()->with('error', 'Anda sudah absen pulang.');
            }

            $absensi->update([
                'jam_pulang' => $sekarang->format('H:i:s')
            ]);

            return back()->with('success', 'Absen pulang berhasil.');
        }
    }
    public function pengajuan()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        if (!$karyawan) {
            abort(403, 'Data karyawan tidak ditemukan');
        }

        $riwayat = IzinCuti::where('karyawan_id', $karyawan->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('karyawan.pengajuan', compact('riwayat'));
    }
    public function storePengajuan(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:Izin,Sakit,Cuti',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|min:5|max:500',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $karyawan = Auth::user()->karyawan;
        if (!$karyawan) {
            abort(403);
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            // FILE KE STORAGE, DB SIMPAN PATH
            $filePath = $request->file('file')->store('izin_cuti', 'public');
        }

        IzinCuti::create([
            'karyawan_id' => $karyawan->id,
            'jenis' => $request->jenis,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'alasan' => $request->alasan,
            'file' => $filePath,
            'status' => 'Menunggu',
        ]);

        return redirect()
            ->route('karyawan.pengajuan')
            ->with('success', 'Pengajuan berhasil dikirim');
    }
    public function riwayat()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        if (!$karyawan) {
            abort(403, 'Data karyawan tidak ditemukan');
        }

        $absensi = Absensi::where('karyawan_id', $karyawan->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalHadir = $absensi->where('status', 'Hadir')->count();
        $totalTerlambat = $absensi->where('status', 'Terlambat')->count();
        $totalIzin = $absensi->whereIn('status', ['Izin', 'Sakit'])->count();
        $totalAlfa = $absensi->where('status', 'Alfa')->count();

        return view('karyawan.riwayatAbsensi', compact(
            'absensi',
            'totalHadir',
            'totalTerlambat',
            'totalIzin',
            'totalAlfa'
        ));
    }

    public function profile()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        if (!$karyawan) {
            abort(403, 'Data karyawan tidak ditemukan');
        }

        return view('karyawan.profile', compact('user', 'karyawan'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'telepon' => 'required|string|max:15',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
        ]);

        $user->update([
            'email' => $request->email,
        ]);

        $karyawan->update([
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui');
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user(); // ✅ user yang login

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama salah'
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password_baru)
        ]);

        return back()->with('success', 'Password berhasil diperbarui');
    }
}

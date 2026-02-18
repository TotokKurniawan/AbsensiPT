<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\HariLibur;
use App\Models\IzinCuti;
use App\Models\Karyawan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $bulan = now()->month;
        $tahun = now()->year;

        // ===== CARD ATAS =====
        $totalKaryawan = Karyawan::count();
        $totalUser = User::count();
        $totalHariLibur = HariLibur::count();
        $izinMenunggu = IzinCuti::where('status', 'Menunggu')->count();

        // ===== STATISTIK BULAN INI =====
        $hadir = Absensi::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->whereIn('status', ['Hadir', 'Terlambat'])
            ->count();

        $totalAbsensi = Absensi::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->count();

        $persentaseHadir = $totalAbsensi > 0
            ? round(($hadir / $totalAbsensi) * 100)
            : 0;

        $totalTerlambat = Absensi::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->where('status', 'Terlambat')
            ->count();

        $totalIzin = Absensi::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->whereIn('status', ['Izin', 'Sakit'])
            ->count();

        $totalAlfa = Absensi::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->where('status', 'Alfa')
            ->count();

        // ===== AKTIVITAS TERBARU =====
        $aktivitas = [];

        $karyawanBaru = Karyawan::latest()->first();
        if ($karyawanBaru) {
            $aktivitas[] = [
                'icon' => 'bi-person-plus',
                'color' => 'success',
                'title' => 'Karyawan Baru Ditambahkan',
                'description' => $karyawanBaru->nama . ' - ' . ($karyawanBaru->jabatan ?? '-'),
                'time' => $karyawanBaru->created_at
                    ? $karyawanBaru->created_at->diffForHumans()
                    : 'Waktu tidak tersedia',
            ];
        }

        $izinTerbaru = IzinCuti::latest()->first();
        if ($izinTerbaru) {
            $aktivitas[] = [
                'icon' => 'bi-file-earmark',
                'color' => 'warning',
                'title' => 'Pengajuan Izin Baru',
                'description' => $izinTerbaru->karyawan->nama ?? 'Karyawan',
                'time' => $izinTerbaru->created_at
                    ? $izinTerbaru->created_at->diffForHumans()
                    : 'Waktu tidak tersedia',
            ];
        }

        $hariLiburTerbaru = HariLibur::latest()->first();
        if ($hariLiburTerbaru) {
            $aktivitas[] = [
                'icon' => 'bi-calendar-check',
                'color' => 'info',
                'title' => 'Hari Libur Ditambahkan',
                'description' => $hariLiburTerbaru->keterangan,
                'time' => $hariLiburTerbaru->created_at
                    ? $hariLiburTerbaru->created_at->diffForHumans()
                    : 'Waktu tidak tersedia',
            ];
        }


        return view('admin.dashboard', compact(
            'totalKaryawan',
            'totalUser',
            'totalHariLibur',
            'izinMenunggu',
            'persentaseHadir',
            'totalTerlambat',
            'totalIzin',
            'aktivitas'
        ));
    }

    public function dataPengajuan()
    {
        $pengajuan = IzinCuti::with('karyawan')
            ->orderBy('created_at', 'desc')
            ->get();

        $menunggu = IzinCuti::where('status', 'Menunggu')->count();
        $disetujui = IzinCuti::where('status', 'Disetujui')->count();
        $ditolak   = IzinCuti::where('status', 'Ditolak')->count();
        $total     = IzinCuti::count();

        return view('admin.dataPengajuan', compact(
            'pengajuan',
            'menunggu',
            'disetujui',
            'ditolak',
            'total'
        ));
    }
    public function setujuiPengajuan($id)
    {
        IzinCuti::findOrFail($id)->update([
            'status' => 'Disetujui'
        ]);

        return back()->with('success', 'Pengajuan disetujui');
    }

    public function tolakPengajuan($id)
    {
        IzinCuti::findOrFail($id)->update([
            'status' => 'Ditolak'
        ]);

        return back()->with('success', 'Pengajuan ditolak');
    }
    public function dataKaryawan()
    {
        $karyawan = Karyawan::with('user')
            ->orderBy('nama', 'asc')
            ->get();

        return view('admin.karyawan.dataKaryawan', compact('karyawan'));
    }
    public function laporanAbsensi(Request $request)
    {
        $bulan = $request->bulan ?? now()->format('Y-m');

        $data = Karyawan::with(['absensi' => function ($q) use ($bulan) {
            $q->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->whereYear('tanggal', Carbon::parse($bulan)->year);
        }])->get();

        $laporan = $data->map(function ($karyawan) {
            $hadir     = $karyawan->absensi->where('status', 'Hadir')->count();
            $terlambat = $karyawan->absensi->where('status', 'Terlambat')->count();
            $izin      = $karyawan->absensi->whereIn('status', ['Izin', 'Sakit'])->count();
            $alfa      = $karyawan->absensi->where('status', 'Alfa')->count();

            $totalHari = $hadir + $terlambat + $izin + $alfa;
            $persen    = $totalHari > 0
                ? round((($hadir + $terlambat) / $totalHari) * 100)
                : 0;

            return [
                'nik'        => $karyawan->nik,
                'nama'       => $karyawan->nama,
                'divisi'     => $karyawan->divisi,
                'hadir'      => $hadir,
                'terlambat'  => $terlambat,
                'izin'       => $izin,
                'alfa'       => $alfa,
                'persen'     => $persen,
            ];
        });

        return view('admin.laporanAbsensi', compact('laporan', 'bulan'));
    }
    public function index(Request $request)
    {
        $bulan  = $request->bulan;
        $divisi = $request->divisi;

        $laporan = $this->buildLaporanAbsensi($bulan, $divisi);

        return view('admin.laporanAbsensi', compact('laporan'));
    }

    public function exportLaporanAbsensiPdf(Request $request)
    {
        $bulan  = $request->bulan;
        $divisi = $request->divisi;

        $laporan = $this->buildLaporanAbsensi($bulan, $divisi);

        $periode = $bulan
            ? Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y')
            : 'Semua Periode';

        $filename = 'laporan-absensi-' . ($bulan ?: now()->format('Y-m')) . '.pdf';

        $pdf = Pdf::loadView('admin.laporanAbsensiPdf', compact('laporan', 'periode', 'bulan', 'divisi'))
            ->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }

    private function buildLaporanAbsensi(?string $bulan, ?string $divisi)
    {
        $query = Absensi::with('karyawan.user');

        if ($bulan) {
            $query->whereYear('tanggal', substr($bulan, 0, 4))
                ->whereMonth('tanggal', substr($bulan, 5, 2));
        }

        if ($divisi) {
            $query->whereHas('karyawan', function ($q) use ($divisi) {
                $q->where('divisi', $divisi);
            });
        }

        $absensi = $query->get();

        return $absensi->groupBy('karyawan_id')->map(function ($items) {
            $karyawan = $items->first()->karyawan;

            $countStatus = function ($records, array $targets) {
                $targets = array_map('strtolower', $targets);

                return $records->filter(function ($item) use ($targets) {
                    $status = strtolower((string) $item->status);

                    return in_array($status, $targets, true);
                })->count();
            };

            $hadir = $countStatus($items, ['hadir']);
            $terlambat = $countStatus($items, ['terlambat']);
            $izin = $countStatus($items, ['izin', 'sakit']);
            $alfa = $countStatus($items, ['alfa']);

            $totalHari = $hadir + $terlambat + $izin + $alfa;
            $persen = $totalHari > 0
                ? round((($hadir + $terlambat) / $totalHari) * 100)
                : 0;

            return [
                'nik'       => $karyawan->nik,
                'nama'      => $karyawan->nama,
                'divisi'    => $karyawan->divisi,
                'hadir'     => $hadir,
                'terlambat' => $terlambat,
                'izin'      => $izin,
                'alfa'      => $alfa,
                'persen'    => $persen,
            ];
        })->values();
    }
    public function hariLibur()
    {
        $hariLibur = HariLibur::orderBy('tanggal', 'asc')->get();

        return view('admin.hariLibur.dataHariLibur', compact('hariLibur'))->with('success', 'Hari libur berhasil ditambahkan');
    }
    public function formHariLibur()
    {
        return view('admin.hariLibur.create')->with('success', 'Hari libur berhasil ditambahkan');;
    }
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date|unique:hari_libur,tanggal',
            'keterangan' => 'required|string|max:255',
            'jenis' => 'required|in:nasional,perusahaan',
        ]);

        HariLibur::create([
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'jenis' => $request->jenis,
        ]);

        return redirect()->route('admin.hariLibur')
            ->with('success', 'Hari libur berhasil ditambahkan')->with('success', 'Hari libur berhasil ditambahkan');;
    }
    public function destroy($id)
    {
        $hariLibur = HariLibur::findOrFail($id);
        $hariLibur->delete();

        return redirect()->route('admin.hariLibur')
            ->with('success', 'Hari libur berhasil dihapus')->with('success', 'Hari libur berhasil ditambahkan');;
    }
    public function formEditHariLibur($id)
    {
        $hariLibur = HariLibur::findOrFail($id);
        return view('admin.hariLibur.edit', compact('hariLibur'))->with('success', 'Hari libur berhasil ditambahkan');;
    }
    public function update(Request $request, $id)
    {
        $hariLibur = HariLibur::findOrFail($id);

        $request->validate([
            'tanggal' => 'required|date|unique:hari_libur,tanggal,' . $hariLibur->id,
            'keterangan' => 'required|string|max:255',
            'jenis' => 'required|in:nasional,perusahaan',
        ]);

        $hariLibur->update([
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'jenis' => $request->jenis,
        ]);

        return redirect()->route('admin.hariLibur')
            ->with('success', 'Hari libur berhasil diperbarui')->with('success', 'Hari libur berhasil ditambahkan');;
    }
    public function createKaryawan()
    {
        return view('admin.karyawan.create')->with('success', 'Data karyawan berhasil ditambahkan');;
    }
    public function storeKaryawan(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|unique:karyawan,nik',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'jabatan' => 'nullable|string|max:100',
            'divisi' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',

        ]);

        DB::transaction(function () use ($request) {

            // 1️⃣ buat user
            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make('password'), // default password
            ]);

            // 2️⃣ buat karyawan
            Karyawan::create([
                'user_id' => $user->id,
                'nik' => $request->nik,
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'divisi' => $request->divisi,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_hp' => $request->telepon,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.dataKaryawan')
            ->with('success', 'Karyawan berhasil ditambahkan')->with('success', 'Hari libur berhasil ditambahkan');;
    }
    public function editKaryawan($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        return view('admin.karyawan.edit', compact('karyawan'))->with('success', 'Data karyawan berhasil diperbarui');
    }
    public function updateKaryawan(Request $request, $id)
    {
        $karyawan = Karyawan::with('user')->findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $karyawan->user_id,
            'jabatan' => 'nullable|string|max:100',
            'divisi' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        DB::transaction(function () use ($request, $karyawan) {

            // update user
            $karyawan->user->update([
                'name' => $request->nama,
                'email' => $request->email,
            ]);

            // update karyawan
            $karyawan->update([
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'divisi' => $request->divisi,
                'no_hp' => $request->telepon,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.dataKaryawan')
            ->with('success', 'Data karyawan berhasil diperbarui')->with('success', 'Data karyawan berhasil diperbarui');;
    }
    public function dataUser()
    {
        $users = User::orderBy('created_at', 'desc')->get();

        return view('admin.user.dataUser', compact('users'));
    }
    public function createUser()
    {
        return view('admin.user.create');
    }
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,karyawan',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.dataUser')
            ->with('success', 'User berhasil ditambahkan');
    }
    public function editUser($id)
    {
        $user = User::findOrFail($id);

        return view('admin.user.edit', compact('user'));
    }
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,karyawan',
            'status' => 'required|in:aktif,nonaktif',
            'password' => 'nullable|min:6',
        ]);

        $data = $request->only(['name', 'email', 'role', 'status']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.dataUser')
            ->with('success', 'User berhasil diperbarui');
    }
}

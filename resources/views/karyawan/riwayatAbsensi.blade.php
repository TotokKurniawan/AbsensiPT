@extends('karyawan.layout.app')

@section('title', 'Riwayat Absensi')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Riwayat Absensi</h1>
        <p class="page-subtitle">Lihat riwayat kehadiran dan absensi Anda</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="custom-card text-center">
                <div
                    style="width: 60px; height: 60px; border-radius: 12px; background: rgba(0, 217, 163, 0.15); color: var(--success); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.75rem;">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">Total Hadir</div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 2rem;">{{ $totalHadir }}</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="custom-card text-center">
                <div
                    style="width: 60px; height: 60px; border-radius: 12px; background: rgba(255, 184, 0, 0.15); color: var(--warning); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.75rem;">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">Terlambat</div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 2rem;">{{ $totalTerlambat }}</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="custom-card text-center">
                <div
                    style="width: 60px; height: 60px; border-radius: 12px; background: rgba(0, 168, 255, 0.15); color: var(--info); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.75rem;">
                    <i class="bi bi-file-earmark-check-fill"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">Izin</div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 2rem;">{{ $totalIzin }}</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="custom-card text-center">
                <div
                    style="width: 60px; height: 60px; border-radius: 12px; background: rgba(255, 51, 102, 0.15); color: var(--danger); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.75rem;">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">Alfa</div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 2rem;">{{ $totalAlfa }}</div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-12">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-table me-2"></i>Detail Riwayat Absensi
                </h5>
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($absensi as $i => $item)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l') }}</td>
                                    <td>{{ $item->jam_masuk ?? '-' }}</td>
                                    <td>{{ $item->jam_pulang ?? '-' }}</td>
                                    <td>
                                        <span
                                            class="badge-custom
            @if ($item->status == 'Hadir') badge-success
            @elseif($item->status == 'Terlambat') badge-warning
            @elseif($item->status == 'Izin') badge-info
            @else badge-danger @endif">
                                            {{ $item->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Belum ada data absensi</td>
                                </tr>
                            @endforelse
                        </tbody>


                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div style="color: var(--text-secondary); font-size: 0.9rem;">
                        Menampilkan 10 dari 100 data
                    </div>
                    <nav>
                        <ul class="pagination mb-0" style="gap: 0.5rem;">
                            <li class="page-item">
                                <a class="page-link" href="#"
                                    style="
                                background: var(--bg-dark);
                                border: 1px solid var(--border);
                                color: var(--text-secondary);
                                border-radius: 8px;
                                padding: 0.5rem 0.75rem;
                            ">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                            <li class="page-item active">
                                <a class="page-link" href="#"
                                    style="
                                background: var(--primary);
                                border: 1px solid var(--primary);
                                color: white;
                                border-radius: 8px;
                                padding: 0.5rem 0.75rem;
                            ">1</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#"
                                    style="
                                background: var(--bg-dark);
                                border: 1px solid var(--border);
                                color: var(--text-secondary);
                                border-radius: 8px;
                                padding: 0.5rem 0.75rem;
                            ">2</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#"
                                    style="
                                background: var(--bg-dark);
                                border: 1px solid var(--border);
                                color: var(--text-secondary);
                                border-radius: 8px;
                                padding: 0.5rem 0.75rem;
                            ">3</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#"
                                    style="
                                background: var(--bg-dark);
                                border: 1px solid var(--border);
                                color: var(--text-secondary);
                                border-radius: 8px;
                                padding: 0.5rem 0.75rem;
                            ">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
@endsection

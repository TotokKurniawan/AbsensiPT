@extends('admin.layout.app')

@section('title', 'Laporan Absensi')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Laporan Absensi</h1>
        <p class="page-subtitle">Lihat dan export laporan kehadiran karyawan</p>
    </div>

    <div class="custom-card mb-4">
        <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
            <i class="bi bi-funnel me-2"></i>Filter Laporan
        </h5>
        <form method="GET" action="{{ route('admin.laporan.absensi') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Bulan</label>
                <input type="month" class="form-control" name="bulan" value="{{ request('bulan', date('Y-m')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Divisi</label>
                <select class="form-select" name="divisi">
                    <option value="">Semua Divisi</option>
                    <option value="IT" {{ request('divisi') == 'IT' ? 'selected' : '' }}>IT</option>
                    <option value="HR" {{ request('divisi') == 'HR' ? 'selected' : '' }}>HR</option>
                    <option value="Finance" {{ request('divisi') == 'Finance' ? 'selected' : '' }}>Finance</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary-custom flex-fill">
                    <i class="bi bi-search me-2"></i>Tampilkan
                </button>
            </div>
        </form>
    </div>

    <div class="custom-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 style="color: var(--text-primary); font-weight: 600; margin: 0;">
                <i class="bi bi-table me-2"></i>Data Laporan
            </h5>
            <div class="d-flex align-items-center gap-2">
                <span style="color: var(--text-secondary); font-size: 0.9rem;">
                    Periode:
                    {{ request('bulan') ? \Carbon\Carbon::createFromFormat('Y-m', request('bulan'))->translatedFormat('F Y') : 'Semua Periode' }}
                </span>
                <a href="{{ route('admin.laporan.absensi.pdf', request()->query()) }}" class="btn-custom btn-primary-custom"
                    target="_blank" rel="noopener" aria-label="Export PDF" title="Export PDF"
                    style="
                        width: 44px;
                        height: 44px;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        padding: 0;
                    ">
                    <i class="bi bi-file-earmark-pdf"></i>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Divisi</th>
                        <th>Hadir</th>
                        <th>Terlambat</th>
                        <th>Izin</th>
                        <th>Alfa</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laporan as $row)
                        <tr>
                            <td>{{ $row['nik'] }}</td>
                            <td>{{ $row['nama'] }}</td>
                            <td>{{ $row['divisi'] }}</td>

                            <td><span class="badge-custom badge-success">{{ $row['hadir'] }}</span></td>
                            <td><span class="badge-custom badge-warning">{{ $row['terlambat'] }}</span></td>
                            <td><span class="badge-custom badge-info">{{ $row['izin'] }}</span></td>
                            <td><span class="badge-custom badge-danger">{{ $row['alfa'] }}</span></td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="flex:1;height:8px;background:var(--border);border-radius:4px;">
                                        <div
                                            style="width: {{ $row['persen'] }}%;height:100%;background:linear-gradient(90deg,var(--success),#00B386);">
                                        </div>
                                    </div>
                                    <span style="font-weight:600">{{ $row['persen'] }}%</span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <div style="color: var(--text-secondary); font-size: 0.9rem;">
                Menampilkan 3 dari 3 data
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4 mb-3">
            <div class="custom-card text-center">
                <div
                    style="
                width: 60px;
                height: 60px;
                border-radius: 12px;
                background: rgba(0, 217, 163, 0.15);
                color: var(--success);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1rem;
                font-size: 1.75rem;
            ">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">
                    Rata-rata Kehadiran
                </div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 2rem;">
                    94%
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="custom-card text-center">
                <div
                    style="
                width: 60px;
                height: 60px;
                border-radius: 12px;
                background: rgba(255, 184, 0, 0.15);
                color: var(--warning);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1rem;
                font-size: 1.75rem;
            ">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">
                    Total Keterlambatan
                </div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 2rem;">
                    6
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="custom-card text-center">
                <div
                    style="
                width: 60px;
                height: 60px;
                border-radius: 12px;
                background: rgba(255, 51, 102, 0.15);
                color: var(--danger);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1rem;
                font-size: 1.75rem;
            ">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">
                    Total Alfa
                </div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 2rem;">
                    1
                </div>
            </div>
        </div>
    </div>
@endsection

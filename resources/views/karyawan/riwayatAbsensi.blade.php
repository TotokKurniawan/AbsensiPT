@extends('karyawan.layout.app')

@section('title', 'Riwayat Absensi')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Riwayat Absensi</h1>
        <p class="page-subtitle">Lihat riwayat kehadiran dan absensi Anda</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="custom-card">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <h5 style="color: var(--text-primary); font-weight: 600; margin: 0;">
                        <i class="bi bi-calendar3 me-2"></i>Filter Riwayat
                    </h5>
                    <div class="d-flex gap-2 flex-wrap">
                        <input type="date" class="form-control" style="width: auto; min-width: 200px;"
                            value="{{ date('Y-m-01') }}" placeholder="Dari Tanggal">
                        <input type="date" class="form-control" style="width: auto; min-width: 200px;"
                            value="{{ date('Y-m-d') }}" placeholder="Sampai Tanggal">
                        <button class="btn-custom btn-primary-custom">
                            <i class="bi bi-search me-2"></i>Filter
                        </button>
                        <button class="btn-custom"
                            style="
                        background: rgba(0, 217, 163, 0.15);
                        color: var(--success);
                    ">
                            <i class="bi bi-file-earmark-excel me-2"></i>Export
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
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
                    Total Hadir
                </div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 2rem;">
                    20
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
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
                    Terlambat
                </div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 2rem;">
                    3
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="custom-card text-center">
                <div
                    style="
                width: 60px;
                height: 60px;
                border-radius: 12px;
                background: rgba(0, 168, 255, 0.15);
                color: var(--info);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1rem;
                font-size: 1.75rem;
            ">
                    <i class="bi bi-file-earmark-check-fill"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">
                    Izin
                </div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 2rem;">
                    2
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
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
                    Alfa
                </div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 2rem;">
                    1
                </div>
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
                                <th>Durasi Kerja</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td style="color: var(--text-primary); font-weight: 500;">03 Feb 2026</td>
                                <td>Selasa</td>
                                <td style="color: var(--text-primary);">08:00</td>
                                <td style="color: var(--text-primary);">17:05</td>
                                <td>9 jam 5 menit</td>
                                <td><span class="badge-custom badge-success">Hadir</span></td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td style="color: var(--text-primary); font-weight: 500;">02 Feb 2026</td>
                                <td>Senin</td>
                                <td style="color: var(--text-primary);">08:15</td>
                                <td style="color: var(--text-primary);">17:00</td>
                                <td>8 jam 45 menit</td>
                                <td><span class="badge-custom badge-warning">Terlambat</span></td>
                                <td>Terlambat 15 menit</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td style="color: var(--text-primary); font-weight: 500;">01 Feb 2026</td>
                                <td>Minggu</td>
                                <td style="color: var(--text-secondary);">-</td>
                                <td style="color: var(--text-secondary);">-</td>
                                <td>-</td>
                                <td><span class="badge-custom badge-info">Libur</span></td>
                                <td>Hari Minggu</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td style="color: var(--text-primary); font-weight: 500;">31 Jan 2026</td>
                                <td>Sabtu</td>
                                <td style="color: var(--text-primary);">08:05</td>
                                <td style="color: var(--text-primary);">12:00</td>
                                <td>3 jam 55 menit</td>
                                <td><span class="badge-custom badge-success">Hadir</span></td>
                                <td>Sabtu (Half Day)</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td style="color: var(--text-primary); font-weight: 500;">30 Jan 2026</td>
                                <td>Jumat</td>
                                <td style="color: var(--text-primary);">07:55</td>
                                <td style="color: var(--text-primary);">17:00</td>
                                <td>9 jam 5 menit</td>
                                <td><span class="badge-custom badge-success">Hadir</span></td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td style="color: var(--text-primary); font-weight: 500;">29 Jan 2026</td>
                                <td>Kamis</td>
                                <td style="color: var(--text-secondary);">-</td>
                                <td style="color: var(--text-secondary);">-</td>
                                <td>-</td>
                                <td><span class="badge-custom badge-info">Izin</span></td>
                                <td>Keperluan keluarga</td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td style="color: var(--text-primary); font-weight: 500;">28 Jan 2026</td>
                                <td>Rabu</td>
                                <td style="color: var(--text-primary);">08:02</td>
                                <td style="color: var(--text-primary);">17:10</td>
                                <td>9 jam 8 menit</td>
                                <td><span class="badge-custom badge-success">Hadir</span></td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td style="color: var(--text-primary); font-weight: 500;">27 Jan 2026</td>
                                <td>Selasa</td>
                                <td style="color: var(--text-primary);">08:20</td>
                                <td style="color: var(--text-primary);">17:00</td>
                                <td>8 jam 40 menit</td>
                                <td><span class="badge-custom badge-warning">Terlambat</span></td>
                                <td>Terlambat 20 menit</td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td style="color: var(--text-primary); font-weight: 500;">26 Jan 2026</td>
                                <td>Senin</td>
                                <td style="color: var(--text-secondary);">-</td>
                                <td style="color: var(--text-secondary);">-</td>
                                <td>-</td>
                                <td><span class="badge-custom badge-danger">Alfa</span></td>
                                <td>Tidak hadir tanpa keterangan</td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td style="color: var(--text-primary); font-weight: 500;">25 Jan 2026</td>
                                <td>Minggu</td>
                                <td style="color: var(--text-secondary);">-</td>
                                <td style="color: var(--text-secondary);">-</td>
                                <td>-</td>
                                <td><span class="badge-custom badge-info">Libur</span></td>
                                <td>Hari Minggu</td>
                            </tr>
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

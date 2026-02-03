@extends('admin.layout.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang di panel administrasi PT Prima Bintang Perkasa</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-label">Total Karyawan</div>
            <div class="stat-value">0</div>
        </div>

        <div class="stat-card success">
            <div class="stat-icon">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div class="stat-label">Total User</div>
            <div class="stat-value">0</div>
        </div>

        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="bi bi-calendar-x-fill"></i>
            </div>
            <div class="stat-label">Hari Libur</div>
            <div class="stat-value">0</div>
        </div>

        <div class="stat-card danger">
            <div class="stat-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="stat-label">Izin Menunggu</div>
            <div class="stat-value">0</div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-graph-up me-2"></i>Aktivitas Terbaru
                </h5>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-badge bg-success">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 style="color: var(--text-primary); font-weight: 600;">Karyawan Baru Ditambahkan</h6>
                            <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0;">
                                Budi Santoso - Staff IT | Hari ini, 10:30 WIB
                            </p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-badge bg-warning">
                            <i class="bi bi-file-earmark"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 style="color: var(--text-primary); font-weight: 600;">Pengajuan Cuti Baru</h6>
                            <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0;">
                                Ahmad Rizki mengajukan cuti | Hari ini, 09:15 WIB
                            </p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-badge bg-info">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 style="color: var(--text-primary); font-weight: 600;">Hari Libur Ditambahkan</h6>
                            <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0;">
                                Tahun Baru 2026 | Kemarin, 14:20 WIB
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="custom-card">
                <h5 class="mb-3" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-calendar-event me-2"></i>Statistik Bulan Ini
                </h5>
                <div class="stats-summary">
                    <div class="summary-item mb-3 pb-3" style="border-bottom: 1px solid var(--border);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="color: var(--text-secondary); font-size: 0.875rem;">
                                <i class="bi bi-check-circle me-2" style="color: var(--success);"></i>
                                Kehadiran
                            </span>
                            <strong style="color: var(--text-primary); font-size: 1.25rem;">95%</strong>
                        </div>
                    </div>
                    <div class="summary-item mb-3 pb-3" style="border-bottom: 1px solid var(--border);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="color: var(--text-secondary); font-size: 0.875rem;">
                                <i class="bi bi-clock me-2" style="color: var(--warning);"></i>
                                Keterlambatan
                            </span>
                            <strong style="color: var(--text-primary); font-size: 1.25rem;">12</strong>
                        </div>
                    </div>
                    <div class="summary-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="color: var(--text-secondary); font-size: 0.875rem;">
                                <i class="bi bi-file-text me-2" style="color: var(--info);"></i>
                                Total Izin
                            </span>
                            <strong style="color: var(--text-primary); font-size: 1.25rem;">5</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--border);
        }

        .timeline-item {
            position: relative;
            padding-bottom: 2rem;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-badge {
            position: absolute;
            left: -30px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            z-index: 1;
        }

        .timeline-badge.bg-success {
            background: var(--success);
        }

        .timeline-badge.bg-warning {
            background: var(--warning);
        }

        .timeline-badge.bg-info {
            background: var(--info);
        }

        .timeline-content {
            padding-left: 25px;
        }
    </style>
@endsection

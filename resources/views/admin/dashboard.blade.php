@extends('admin.layout.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header mb-4">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">
            Selamat datang di panel administrasi <strong>PT Prima Bintang Perkasa</strong>
        </p>
    </div>

    {{-- STAT CARDS --}}
    <div class="stats-grid mb-4">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-label">Total Karyawan</div>
            <div class="stat-value">{{ $totalKaryawan ?? 0 }}</div>
        </div>

        <div class="stat-card success">
            <div class="stat-icon">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div class="stat-label">Total User</div>
            <div class="stat-value">{{ $totalUser ?? 0 }}</div>
        </div>

        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="bi bi-calendar-x-fill"></i>
            </div>
            <div class="stat-label">Hari Libur</div>
            <div class="stat-value">{{ $totalHariLibur ?? 0 }}</div>
        </div>

        <div class="stat-card danger">
            <div class="stat-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="stat-label">Izin Menunggu</div>
            <div class="stat-value">{{ $izinMenunggu ?? 0 }}</div>
        </div>
    </div>

    <div class="row">
        {{-- AKTIVITAS --}}
        <div class="col-lg-8 mb-4">
            <div class="custom-card">
                <h5 class="mb-4 fw-semibold text-primary">
                    <i class="bi bi-graph-up me-2"></i> Aktivitas Terbaru
                </h5>

                <div class="timeline">
                    @forelse ($aktivitas as $item)
                        <div class="timeline-item">
                            <div class="timeline-badge bg-{{ $item['color'] }}">
                                <i class="bi {{ $item['icon'] }}"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="fw-semibold">{{ $item['title'] }}</h6>
                                <p class="text-muted small mb-0">
                                    {{ $item['description'] }} |
                                    {{ $item['time'] }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">Belum ada aktivitas terbaru.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="col-lg-4 mb-4">
            <div class="custom-card">
                <h5 class="mb-3 fw-semibold text-primary">
                    <i class="bi bi-calendar-event me-2"></i> Statistik Bulan Ini
                </h5>

                <div class="stats-summary">
                    <div class="summary-item mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Kehadiran
                            </span>
                            <strong>{{ $persentaseHadir ?? 0 }}%</strong>
                        </div>
                    </div>

                    <div class="summary-item mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">
                                <i class="bi bi-clock text-warning me-2"></i>
                                Keterlambatan
                            </span>
                            <strong>{{ $totalTerlambat ?? 0 }} Orang</strong>
                        </div>
                    </div>

                    <div class="summary-item">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">
                                <i class="bi bi-file-text text-info me-2"></i>
                                Total Alfa
                            </span>
                            <strong>{{ $totalAlfa ?? 0 }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- STYLE KHUSUS --}}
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
            color: #fff;
        }

        .timeline-content {
            padding-left: 25px;
        }
    </style>
@endsection

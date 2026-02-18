@extends('karyawan.layout.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang kembali! Berikut ringkasan absensi Anda</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div class="stat-label">Hadir</div>
            <div class="stat-value">{{ $hadir }}</div>
        </div>

        <div class="stat-card info">
            <div class="stat-icon">
                <i class="bi bi-file-earmark-check-fill"></i>
            </div>
            <div class="stat-label">Izin</div>
            <div class="stat-value">{{ $izin }}</div>
        </div>

        <div class="stat-card danger">
            <div class="stat-icon">
                <i class="bi bi-x-circle-fill"></i>
            </div>
            <div class="stat-label">Alfa</div>
            <div class="stat-value">{{ $alfa }}</div>
        </div>

        <div class="stat-card secondary">
            <div class="stat-icon">
                <i class="bi bi-calendar-check-fill"></i>
            </div>
            <div class="stat-label">Cuti</div>
            <div class="stat-value">{{ $cuti }}</div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-graph-up me-2"></i>Aktivitas Terkini
                </h5>
                <div class="timeline">
                    @forelse ($aktivitas as $item)
                        <div class="timeline-item">
                            <div
                                class="timeline-badge
                {{ $item->status == 'Hadir' ? 'bg-success' : 'bg-info' }}">
                                <i class="bi bi-check"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>{{ $item->status }}</h6>
                                <p style="font-size: 0.875rem;">
                                    {{ $item->created_at?->diffForHumans() ?? '-' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">Belum ada aktivitas</p>
                    @endforelse
                </div>


            </div>
        </div>

        <div class="col-md-4">
            <div class="custom-card">
                <h5 class="mb-3" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-calendar-event me-2"></i>Info Hari Ini
                </h5>
                <div class="info-box">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3"
                        style="border-bottom: 1px solid var(--border);">
                        <span style="color: var(--text-secondary); font-size: 0.875rem;">Tanggal</span>
                        <strong style="color: var(--text-primary);">{{ date('d F Y') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3"
                        style="border-bottom: 1px solid var(--border);">
                        <span style="color: var(--text-secondary); font-size: 0.875rem;">Jam</span>
                        <strong style="color: var(--text-primary);" id="currentTime">{{ date('H:i:s') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="color: var(--text-secondary); font-size: 0.875rem;">Status</span>
                        <span class="badge-custom badge-success">Aktif</span>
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

        .timeline-badge.bg-info {
            background: var(--info);
        }

        .timeline-content {
            padding-left: 25px;
        }
    </style>

    <script>
        // Update current time every second
        setInterval(() => {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            });
            document.getElementById('currentTime').textContent = timeString;
        }, 1000);
    </script>
@endsection

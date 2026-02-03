@extends('karyawan.layout.app')

@section('title', 'Absensi')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Absensi</h1>
        <p class="page-subtitle">Lakukan absensi masuk dan pulang di sini</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="custom-card text-center" style="padding: 3rem;">
                <div class="clock-display mb-4">
                    <div class="date-display mb-3">
                        <i class="bi bi-calendar3" style="color: var(--primary); font-size: 2rem; margin-bottom: 1rem;"></i>
                        <h3
                            style="color: var(--text-primary); font-family: 'Archivo Black', sans-serif; margin-bottom: 0.5rem;">
                            {{ date('d F Y') }}
                        </h3>
                        <p style="color: var(--text-secondary); font-size: 0.95rem;">
                            {{ date('l') }}
                        </p>
                    </div>

                    <div class="time-display mb-4">
                        <h1 id="liveTime"
                            style="
                        font-family: 'Archivo Black', sans-serif;
                        font-size: 4rem;
                        background: linear-gradient(135deg, var(--primary), var(--accent));
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        background-clip: text;
                        margin-bottom: 0;
                    ">
                            {{ date('H:i:s') }}
                        </h1>
                        <p style="color: var(--text-secondary); font-size: 1rem; margin-top: 0.5rem;">
                            Waktu Indonesia Barat (WIB)
                        </p>
                    </div>
                </div>

                <div class="status-info mb-4 p-3"
                    style="
                background: rgba(0, 102, 255, 0.1);
                border: 1px solid rgba(0, 102, 255, 0.2);
                border-radius: 12px;
            ">
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">
                                Status Absen Hari Ini
                            </div>
                            <div style="color: var(--text-primary); font-weight: 600; font-size: 1.1rem;">
                                <span class="badge-custom badge-success">Sudah Absen Masuk</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">
                                Waktu Absen Masuk
                            </div>
                            <div style="color: var(--text-primary); font-weight: 600; font-size: 1.1rem;">
                                08:00 WIB
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="#">
                    @csrf
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <button type="submit" name="type" value="masuk" class="btn-custom btn-success-custom"
                            style="
                        min-width: 200px;
                        padding: 1.25rem 2rem;
                        font-size: 1.1rem;
                    ">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Absen Masuk
                        </button>
                        <button type="submit" name="type" value="pulang" class="btn-custom btn-danger-custom"
                            style="
                        min-width: 200px;
                        padding: 1.25rem 2rem;
                        font-size: 1.1rem;
                    ">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Absen Pulang
                        </button>
                    </div>
                </form>

                <div class="info-text mt-4 p-3"
                    style="
                background: rgba(255, 184, 0, 0.1);
                border: 1px solid rgba(255, 184, 0, 0.2);
                border-radius: 12px;
            ">
                    <i class="bi bi-info-circle me-2" style="color: var(--warning);"></i>
                    <span style="color: var(--text-secondary); font-size: 0.9rem;">
                        Jam kerja: <strong style="color: var(--text-primary);">08:00 - 17:00</strong> |
                        Toleransi keterlambatan: <strong style="color: var(--text-primary);">15 menit</strong>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-8 mx-auto">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-graph-up me-2"></i>Statistik Minggu Ini
                </h5>
                <div class="row text-center">
                    <div class="col-6 col-md-3 mb-3">
                        <div class="stat-mini">
                            <div class="stat-mini-icon mb-2"
                                style="
                            width: 50px;
                            height: 50px;
                            border-radius: 12px;
                            background: rgba(0, 217, 163, 0.15);
                            color: var(--success);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto;
                            font-size: 1.5rem;
                        ">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div style="color: var(--text-secondary); font-size: 0.8rem; margin-bottom: 0.25rem;">Hadir
                            </div>
                            <div style="color: var(--text-primary); font-weight: 700; font-size: 1.5rem;">5</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="stat-mini">
                            <div class="stat-mini-icon mb-2"
                                style="
                            width: 50px;
                            height: 50px;
                            border-radius: 12px;
                            background: rgba(255, 184, 0, 0.15);
                            color: var(--warning);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto;
                            font-size: 1.5rem;
                        ">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div style="color: var(--text-secondary); font-size: 0.8rem; margin-bottom: 0.25rem;">Terlambat
                            </div>
                            <div style="color: var(--text-primary); font-weight: 700; font-size: 1.5rem;">1</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="stat-mini">
                            <div class="stat-mini-icon mb-2"
                                style="
                            width: 50px;
                            height: 50px;
                            border-radius: 12px;
                            background: rgba(0, 168, 255, 0.15);
                            color: var(--info);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto;
                            font-size: 1.5rem;
                        ">
                                <i class="bi bi-file-text"></i>
                            </div>
                            <div style="color: var(--text-secondary); font-size: 0.8rem; margin-bottom: 0.25rem;">Izin</div>
                            <div style="color: var(--text-primary); font-weight: 700; font-size: 1.5rem;">0</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="stat-mini">
                            <div class="stat-mini-icon mb-2"
                                style="
                            width: 50px;
                            height: 50px;
                            border-radius: 12px;
                            background: rgba(255, 51, 102, 0.15);
                            color: var(--danger);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto;
                            font-size: 1.5rem;
                        ">
                                <i class="bi bi-x-lg"></i>
                            </div>
                            <div style="color: var(--text-secondary); font-size: 0.8rem; margin-bottom: 0.25rem;">Alfa</div>
                            <div style="color: var(--text-primary); font-weight: 700; font-size: 1.5rem;">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Update live time
        function updateTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('liveTime').textContent = `${hours}:${minutes}:${seconds}`;
        }

        setInterval(updateTime, 1000);
        updateTime();
    </script>
@endsection

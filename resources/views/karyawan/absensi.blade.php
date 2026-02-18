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
                                @if ($absensiHariIni)
                                    <span class="badge-custom badge-success">
                                        Sudah Absen Masuk
                                    </span>
                                @else
                                    <span class="badge-custom badge-warning">
                                        Belum Absen
                                    </span>
                                @endif
                            </div>
                            <div
                                style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem; margin-top: 5pt;">
                                Status Absen Pulang Hari Ini
                            </div>
                            <div class="mt-2">
                                @if ($absensiPulangHariIni)
                                    <span class="badge-custom badge-success">
                                        Sudah Absen Pulang
                                    </span>
                                @else
                                    <span class="badge-custom badge-warning">
                                        Belum Absen Pulang
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">
                                Waktu Absen Masuk
                            </div>
                            <div style="color: var(--text-primary); font-weight: 600; font-size: 1.1rem;">
                                {{ optional($absensiHariIni)->jam_masuk ? optional($absensiHariIni)->jam_masuk . ' WIB' : '-' }}
                            </div>
                            <div style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">
                                Waktu Absen Pulang
                            </div>
                            <div style="color: var(--text-primary); font-weight: 600; font-size: 1.1rem;">
                                {{ optional($absensiHariIni)->jam_pulang ? optional($absensiHariIni)->jam_pulang . ' WIB' : '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @php
                $sudahMasuk = (bool) $absensiHariIni;
                $sudahPulang = (bool) $absensiPulangHariIni;
                $disableMasuk = $sudahMasuk;
                $disablePulang = !$sudahMasuk || $sudahPulang;
            @endphp
            <form method="POST" action="{{ route('karyawan.absensi.store') }}">
                @csrf
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <button type="submit" name="type" value="masuk" class="btn-custom btn-success-custom"
                        @if ($disableMasuk) disabled aria-disabled="true" @endif
                        style="
                        min-width: 200px;
                        padding: 1.25rem 2rem;
                        font-size: 1.1rem;
                        {{ $disableMasuk ? 'opacity: 0.6; cursor: not-allowed;' : '' }}
                    ">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Absen Masuk
                    </button>
                    <button type="submit" name="type" value="pulang" class="btn-custom btn-danger-custom"
                        @if ($disablePulang) disabled aria-disabled="true" @endif
                        style="
                        min-width: 200px;
                        padding: 1.25rem 2rem;
                        font-size: 1.1rem;
                        {{ $disablePulang ? 'opacity: 0.6; cursor: not-allowed;' : '' }}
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

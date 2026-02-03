@extends('admin.layout.app')

@section('title', 'Pengajuan Izin / Cuti')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Pengajuan Izin / Cuti</h1>
        <p class="page-subtitle">Kelola permohonan izin dan cuti karyawan</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="custom-card text-center" style="padding: 1.25rem;">
                <div
                    style="
                width: 50px;
                height: 50px;
                border-radius: 12px;
                background: rgba(255, 184, 0, 0.15);
                color: var(--warning);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 0.75rem;
                font-size: 1.5rem;
            ">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.8rem; margin-bottom: 0.5rem;">
                    Menunggu
                </div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 1.5rem;">
                    5
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="custom-card text-center" style="padding: 1.25rem;">
                <div
                    style="
                width: 50px;
                height: 50px;
                border-radius: 12px;
                background: rgba(0, 217, 163, 0.15);
                color: var(--success);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 0.75rem;
                font-size: 1.5rem;
            ">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.8rem; margin-bottom: 0.5rem;">
                    Disetujui
                </div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 1.5rem;">
                    23
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="custom-card text-center" style="padding: 1.25rem;">
                <div
                    style="
                width: 50px;
                height: 50px;
                border-radius: 12px;
                background: rgba(255, 51, 102, 0.15);
                color: var(--danger);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 0.75rem;
                font-size: 1.5rem;
            ">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.8rem; margin-bottom: 0.5rem;">
                    Ditolak
                </div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 1.5rem;">
                    3
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="custom-card text-center" style="padding: 1.25rem;">
                <div
                    style="
                width: 50px;
                height: 50px;
                border-radius: 12px;
                background: rgba(0, 102, 255, 0.15);
                color: var(--primary);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 0.75rem;
                font-size: 1.5rem;
            ">
                    <i class="bi bi-list-check"></i>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.8rem; margin-bottom: 0.5rem;">
                    Total
                </div>
                <div style="color: var(--text-primary); font-weight: 700; font-size: 1.5rem;">
                    31
                </div>
            </div>
        </div>
    </div>

    <div class="custom-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 style="color: var(--text-primary); font-weight: 600; margin: 0;">
                <i class="bi bi-file-earmark-text me-2"></i>Daftar Pengajuan
            </h5>
            <div class="d-flex gap-2">
                <select class="form-select" style="width: auto; min-width: 150px;">
                    <option>Semua Status</option>
                    <option>Menunggu</option>
                    <option>Disetujui</option>
                    <option>Ditolak</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="color: var(--text-primary); font-weight: 500;">Budi Santoso</td>
                        <td><span class="badge-custom badge-info">Cuti</span></td>
                        <td>10 Jan - 12 Jan 2026</td>
                        <td>Keperluan keluarga</td>
                        <td><span class="badge-custom badge-warning">Menunggu</span></td>
                        <td>
                            <button class="btn btn-sm btn-success-custom" style="padding: 0.5rem 1rem;">
                                <i class="bi bi-check-lg"></i> Setujui
                            </button>
                            <button class="btn btn-sm btn-danger-custom" style="padding: 0.5rem 1rem;">
                                <i class="bi bi-x-lg"></i> Tolak
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td style="color: var(--text-primary); font-weight: 500;">Ahmad Rizki</td>
                        <td><span class="badge-custom badge-danger">Sakit</span></td>
                        <td>08 Jan - 08 Jan 2026</td>
                        <td>Sakit demam</td>
                        <td><span class="badge-custom badge-success">Disetujui</span></td>
                        <td>
                            <button class="btn btn-sm"
                                style="
                            background: rgba(0, 102, 255, 0.1);
                            color: var(--primary);
                            border: none;
                            padding: 0.5rem 1rem;
                            border-radius: 8px;
                        ">
                                <i class="bi bi-eye"></i> Detail
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td style="color: var(--text-primary); font-weight: 500;">Siti Nurjanah</td>
                        <td><span class="badge-custom badge-warning">Izin</span></td>
                        <td>05 Jan - 05 Jan 2026</td>
                        <td>Urusan keluarga</td>
                        <td><span class="badge-custom badge-warning">Menunggu</span></td>
                        <td>
                            <button class="btn btn-sm btn-success-custom" style="padding: 0.5rem 1rem;">
                                <i class="bi bi-check-lg"></i> Setujui
                            </button>
                            <button class="btn btn-sm btn-danger-custom" style="padding: 0.5rem 1rem;">
                                <i class="bi bi-x-lg"></i> Tolak
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

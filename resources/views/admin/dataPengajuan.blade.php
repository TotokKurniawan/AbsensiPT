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
                    {{ $menunggu }}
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
                    {{ $disetujui }}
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
                    {{ $ditolak }}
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
                    {{ $total }}
                </div>
            </div>
        </div>
    </div>

    <div class="custom-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 style="color: var(--text-primary); font-weight: 600; margin: 0;">
                <i class="bi bi-file-earmark-text me-2"></i>Daftar Pengajuan
            </h5>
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
                    @forelse ($pengajuan as $item)
                        <tr>
                            <td style="color: var(--text-primary); font-weight: 500;">
                                {{ $item->karyawan->nama }}
                            </td>

                            <td>
                                <span
                                    class="badge-custom
                    @if ($item->jenis == 'Cuti') badge-info
                    @elseif ($item->jenis == 'Sakit') badge-danger
                    @else badge-warning @endif
                ">
                                    {{ $item->jenis }}
                                </span>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}
                                -
                                {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}
                            </td>

                            <td>{{ $item->alasan }}</td>

                            <td>
                                <span
                                    class="badge-custom
                    @if ($item->status == 'Menunggu') badge-warning
                    @elseif ($item->status == 'Disetujui') badge-success
                    @else badge-danger @endif
                ">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>
                                @if ($item->status == 'Menunggu')
                                    <form action="{{ route('admin.pengajuan.setujui', $item->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-sm btn-success-custom">
                                            <i class="bi bi-check-lg"></i> Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.pengajuan.tolak', $item->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-sm btn-danger-custom">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada pengajuan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

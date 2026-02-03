@extends('admin.layout.app')

@section('title', 'Data Hari Libur')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Data Hari Libur</h1>
        <p class="page-subtitle">Kelola hari libur dan tanggal merah perusahaan</p>
    </div>

    <div class="custom-card mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h5 style="color: var(--text-primary); font-weight: 600; margin: 0;">
                <i class="bi bi-calendar-x me-2"></i>Daftar Hari Libur
            </h5>
            <a href="{{ route('admin.formHariLibur') }}" class="btn btn-primary-custom">
                <i class="bi bi-plus-circle me-2"></i>Tambah Hari Libur
            </a>
        </div>
    </div>

    <div class="custom-card">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Hari</th>
                        <th>Keterangan</th>
                        <th>Jenis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="color: var(--text-primary); font-weight: 500;">01 Januari 2026</td>
                        <td>Kamis</td>
                        <td style="color: var(--text-primary); font-weight: 500;">Tahun Baru</td>
                        <td><span class="badge-custom badge-danger">Libur Nasional</span></td>
                        <td>
                            <a href="{{ route('admin.formEditHariLibur') }}" class="btn btn-sm btn-warning-custom"
                                style="padding: 0.5rem 1rem;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <button class="btn btn-sm btn-danger-custom" style="padding: 0.5rem 1rem;">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td style="color: var(--text-primary); font-weight: 500;">17 Agustus 2026</td>
                        <td>Senin</td>
                        <td style="color: var(--text-primary); font-weight: 500;">HUT RI ke-81</td>
                        <td><span class="badge-custom badge-danger">Libur Nasional</span></td>
                        <td>
                            <a href="{{ route('admin.formEditHariLibur') }}" class="btn btn-sm btn-warning-custom"
                                style="padding: 0.5rem 1rem;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <button class="btn btn-sm btn-danger-custom" style="padding: 0.5rem 1rem;">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td style="color: var(--text-primary); font-weight: 500;">25 Desember 2026</td>
                        <td>Jumat</td>
                        <td style="color: var(--text-primary); font-weight: 500;">Natal</td>
                        <td><span class="badge-custom badge-danger">Libur Nasional</span></td>
                        <td>
                            <a href="{{ route('admin.formEditHariLibur') }}" class="btn btn-sm btn-warning-custom"
                                style="padding: 0.5rem 1rem;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <button class="btn btn-sm btn-danger-custom" style="padding: 0.5rem 1rem;">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

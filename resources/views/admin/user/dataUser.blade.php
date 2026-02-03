@extends('admin.layout.app')

@section('title', 'Data User')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Data User</h1>
        <p class="page-subtitle">Kelola akun pengguna sistem</p>
    </div>

    <div class="custom-card mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h5 style="color: var(--text-primary); font-weight: 600; margin: 0;">
                <i class="bi bi-person-badge me-2"></i>Daftar User
            </h5>
            <a href="/admin/user/create" class="btn btn-primary-custom">
                <i class="bi bi-plus-circle me-2"></i>Tambah User
            </a>
        </div>
    </div>

    <div class="custom-card">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Terakhir Login</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="color: var(--text-primary); font-weight: 500;">
                            <div class="d-flex align-items-center gap-2">
                                <div
                                    style="
                                width: 36px;
                                height: 36px;
                                border-radius: 50%;
                                background: linear-gradient(135deg, var(--primary), var(--accent));
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: white;
                                font-weight: 700;
                                font-size: 0.9rem;
                            ">
                                    AU</div>
                                Admin Utama
                            </div>
                        </td>
                        <td>admin@primabintang.com</td>
                        <td><span class="badge-custom badge-primary">Admin</span></td>
                        <td><span class="badge-custom badge-success">Aktif</span></td>
                        <td>03 Feb 2026, 08:30</td>
                        <td>
                            <a href="/admin/user/edit" class="btn btn-sm btn-warning-custom" style="padding: 0.5rem 1rem;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="color: var(--text-primary); font-weight: 500;">
                            <div class="d-flex align-items-center gap-2">
                                <div
                                    style="
                                width: 36px;
                                height: 36px;
                                border-radius: 50%;
                                background: linear-gradient(135deg, var(--success), #00B386);
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: white;
                                font-weight: 700;
                                font-size: 0.9rem;
                            ">
                                    BS</div>
                                Budi Santoso
                            </div>
                        </td>
                        <td>budi.santoso@primabintang.com</td>
                        <td><span class="badge-custom badge-info">Karyawan</span></td>
                        <td><span class="badge-custom badge-success">Aktif</span></td>
                        <td>03 Feb 2026, 07:55</td>
                        <td>
                            <a href="/admin/user/edit" class="btn btn-sm btn-warning-custom" style="padding: 0.5rem 1rem;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

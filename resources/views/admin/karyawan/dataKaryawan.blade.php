@extends('admin.layout.app')

@section('title', 'Data Karyawan')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Data Karyawan</h1>
        <p class="page-subtitle">Kelola informasi karyawan perusahaan</p>
    </div>

    <div class="custom-card mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h5 style="color: var(--text-primary); font-weight: 600; margin: 0;">
                <i class="bi bi-people me-2"></i>Daftar Karyawan
            </h5>
            <div class="d-flex gap-2">
                <input type="text" class="form-control" placeholder="Cari karyawan..." style="width: 250px;">
                <a href="/admin/karyawan/create" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Karyawan
                </a>
            </div>
        </div>
    </div>

    <div class="custom-card">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Divisi</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="color: var(--text-primary); font-weight: 600;">EMP001</td>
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
                                    BS</div>
                                Budi Santoso
                            </div>
                        </td>
                        <td>Staff IT</td>
                        <td><span class="badge-custom badge-primary">IT</span></td>
                        <td>budi.santoso@primabintang.com</td>
                        <td><span class="badge-custom badge-success">Aktif</span></td>
                        <td>
                            <a href="/admin/karyawan/edit" class="btn btn-sm btn-warning-custom"
                                style="padding: 0.5rem 1rem;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="color: var(--text-primary); font-weight: 600;">EMP002</td>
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
                                    AR</div>
                                Ahmad Rizki
                            </div>
                        </td>
                        <td>HR Manager</td>
                        <td><span class="badge-custom badge-warning">HR</span></td>
                        <td>ahmad.rizki@primabintang.com</td>
                        <td><span class="badge-custom badge-success">Aktif</span></td>
                        <td>
                            <a href="/admin/karyawan/edit" class="btn btn-sm btn-warning-custom"
                                style="padding: 0.5rem 1rem;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="color: var(--text-primary); font-weight: 600;">EMP003</td>
                        <td style="color: var(--text-primary); font-weight: 500;">
                            <div class="d-flex align-items-center gap-2">
                                <div
                                    style="
                                width: 36px;
                                height: 36px;
                                border-radius: 50%;
                                background: linear-gradient(135deg, var(--info), #0087CC);
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: white;
                                font-weight: 700;
                                font-size: 0.9rem;
                            ">
                                    SN</div>
                                Siti Nurjanah
                            </div>
                        </td>
                        <td>Finance Staff</td>
                        <td><span class="badge-custom badge-success">Finance</span></td>
                        <td>siti.nurjanah@primabintang.com</td>
                        <td><span class="badge-custom badge-success">Aktif</span></td>
                        <td>
                            <a href="/admin/karyawan/edit" class="btn btn-sm btn-warning-custom"
                                style="padding: 0.5rem 1rem;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

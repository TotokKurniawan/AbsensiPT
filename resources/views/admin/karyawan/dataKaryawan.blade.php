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
            <div class="d-flex gap-2 flex-wrap w-100 w-md-auto">
                <input type="text" class="form-control w-100" placeholder="Cari karyawan..." style="min-width: 200px;">
                <a href="/admin/karyawan/create" class="btn btn-primary-custom w-100 w-sm-auto">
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
                    @forelse ($karyawan as $item)
                        <tr>
                            <td style="color: var(--text-primary); font-weight: 600;">
                                {{ $item->nik }}
                            </td>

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
                                        {{ strtoupper(substr($item->nama, 0, 2)) }}
                                    </div>
                                    {{ $item->nama }}
                                </div>
                            </td>

                            <td>{{ $item->jabatan }}</td>

                            <td>
                                <span class="badge-custom badge-primary">
                                    {{ $item->divisi }}
                                </span>
                            </td>

                            <td>
                                {{ $item->user->email ?? '-' }}
                            </td>

                            <td>
                                @if ($item->status === 'aktif')
                                    <span class="badge-custom badge-success">Aktif</span>
                                @else
                                    <span class="badge-custom badge-danger">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.editKaryawan', $item->id) }}" class="btn btn-sm btn-warning-custom"
                                    style="padding: 0.5rem 1rem;">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Belum ada data karyawan
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
@endsection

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
                    @forelse ($users as $user)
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
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    {{ $user->name }}
                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                @if ($user->role === 'admin')
                                    <span class="badge-custom badge-primary">Admin</span>
                                @else
                                    <span class="badge-custom badge-info">Karyawan</span>
                                @endif
                            </td>

                            <td>
                                @if ($user->status === 'aktif')
                                    <span class="badge-custom badge-success">Aktif</span>
                                @else
                                    <span class="badge-custom badge-danger">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                {{ $user->last_login_at ? $user->last_login_at->format('d M Y, H:i') : '-' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-sm btn-warning-custom"
                                    style="padding: 0.5rem 1rem;">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data user
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
@endsection

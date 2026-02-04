@extends('admin.layout.app')

@section('title', 'Edit User')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Edit User</h1>
        <p class="page-subtitle">Ubah informasi akun pengguna</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-pencil-square me-2"></i>Form Edit User
                </h5>
                <form method="POST" action="{{ route('admin.user.update', $user->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="form-label">
                            <i class="bi bi-person me-2"></i>Nama Lengkap
                        </label>
                        <input type="text" id="name" name="name" class="form-control"
                            value="{{ $user->name ?? 'Admin Utama' }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope me-2"></i>Email
                        </label>
                        <input type="email" id="email" name="email" class="form-control"
                            value="{{ $user->email ?? 'admin@example.com' }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">
                            <i class="bi bi-key me-2"></i>Password Baru (Opsional)
                        </label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Kosongkan jika tidak ingin mengubah password">
                        <small style="color: var(--text-secondary);">Kosongkan jika tidak ingin mengubah password</small>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="role" class="form-label">
                                <i class="bi bi-shield-check me-2"></i>Role
                            </label>
                            <select id="role" name="role" class="form-select" required>
                                <option value="admin" {{ ($user->role ?? 'admin') == 'admin' ? 'selected' : '' }}>Admin
                                </option>
                                <option value="karyawan" {{ ($user->role ?? '') == 'karyawan' ? 'selected' : '' }}>Karyawan
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">
                                <i class="bi bi-toggle-on me-2"></i>Status
                            </label>
                            <select id="status" name="status" class="form-select">
                                <option value="aktif" {{ ($user->status ?? 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif
                                </option>
                                <option value="nonaktif" {{ ($user->status ?? '') == 'nonaktif' ? 'selected' : '' }}>
                                    Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-success-custom">
                            <i class="bi bi-check-circle me-2"></i>Update
                        </button>
                        <a href="{{ route('admin.dataUser') }}" class="btn btn-secondary-custom">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

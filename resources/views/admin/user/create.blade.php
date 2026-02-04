@extends('admin.layout.app')

@section('title', 'Tambah User')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Tambah User</h1>
        <p class="page-subtitle">Tambahkan akun pengguna baru</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-person-plus me-2"></i>Form Tambah User
                </h5>
                <form method="POST" action="{{ route('admin.user.store') }}">
                    @csrf


                    <div class="mb-4">
                        <label for="name" class="form-label">
                            <i class="bi bi-person me-2"></i>Nama Lengkap
                        </label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Nama User"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope me-2"></i>Email
                        </label>
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="email@example.com" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">
                            <i class="bi bi-key me-2"></i>Password
                        </label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Minimal 8 karakter" required>
                        <small style="color: var(--text-secondary);">Password minimal 8 karakter</small>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="role" class="form-label">
                                <i class="bi bi-shield-check me-2"></i>Role
                            </label>
                            <select id="role" name="role" class="form-select" required>
                                <option value="">Pilih Role</option>
                                <option value="admin">Admin</option>
                                <option value="karyawan">Karyawan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">
                                <i class="bi bi-toggle-on me-2"></i>Status
                            </label>
                            <select id="status" name="status" class="form-select">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-check-circle me-2"></i>Simpan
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

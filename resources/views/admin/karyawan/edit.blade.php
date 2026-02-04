@extends('admin.layout.app')

@section('title', 'Edit Karyawan')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Edit Karyawan</h1>
        <p class="page-subtitle">Ubah informasi karyawan</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-pencil-square me-2"></i>Form Edit Karyawan
                </h5>

                <form method="POST" action="{{ route('admin.karyawan.update', $karyawan->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="nik" class="form-label">
                                <i class="bi bi-credit-card me-2"></i>NIK
                            </label>
                            <input type="text" id="nik" name="nik" class="form-control"
                                value="{{ $karyawan->nik ?? 'EMP001' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="nama" class="form-label">
                                <i class="bi bi-person me-2"></i>Nama Lengkap
                            </label>
                            <input type="text" id="nama" name="nama" class="form-control"
                                value="{{ $karyawan->nama ?? 'Budi Santoso' }}" required>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope me-2"></i>Email
                            </label>
                            <input readonly type="email" id="email" name="email" class="form-control"
                                value="{{ $karyawan->email ?? 'budi@example.com' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="telepon" class="form-label">
                                <i class="bi bi-telephone me-2"></i>No. Telepon
                            </label>
                            <input type="tel" id="telepon" name="telepon" class="form-control"
                                value="{{ $karyawan->telepon ?? '08123456789' }}">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="jabatan" class="form-label">
                                <i class="bi bi-briefcase me-2"></i>Jabatan
                            </label>
                            <input type="text" id="jabatan" name="jabatan" class="form-control"
                                value="{{ $karyawan->jabatan ?? 'Staff IT' }}">
                        </div>
                        <div class="col-md-6">
                            <label for="divisi" class="form-label">
                                <i class="bi bi-building me-2"></i>Divisi
                            </label>
                            <select id="divisi" name="divisi" class="form-select">
                                <option value="IT" {{ ($karyawan->divisi ?? 'IT') == 'IT' ? 'selected' : '' }}>IT
                                </option>
                                <option value="HR" {{ ($karyawan->divisi ?? '') == 'HR' ? 'selected' : '' }}>HR</option>
                                <option value="Finance" {{ ($karyawan->divisi ?? '') == 'Finance' ? 'selected' : '' }}>
                                    Finance</option>
                                <option value="Marketing" {{ ($karyawan->divisi ?? '') == 'Marketing' ? 'selected' : '' }}>
                                    Marketing</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label">
                            <i class="bi bi-toggle-on me-2"></i>Status
                        </label>
                        <select id="status" name="status" class="form-select">
                            <option value="aktif" {{ ($karyawan->status ?? 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif
                            </option>
                            <option value="nonaktif" {{ ($karyawan->status ?? '') == 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif</option>
                        </select>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-success-custom">
                            <i class="bi bi-check-circle me-2"></i>Update
                        </button>
                        <a href="{{ route('admin.dataKaryawan') }}" class="btn btn-secondary-custom">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

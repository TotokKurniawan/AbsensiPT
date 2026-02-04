@extends('admin.layout.app')

@section('title', 'Tambah Karyawan')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Tambah Karyawan</h1>
        <p class="page-subtitle">Tambahkan data karyawan baru</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-person-plus me-2"></i>Form Tambah Karyawan
                </h5>

                <form method="POST" action="{{ route('admin.karyawan.store') }}">
                    @csrf

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="nik" class="form-label">
                                <i class="bi bi-credit-card me-2"></i>NIK
                            </label>
                            <input type="text" id="nik" name="nik" class="form-control" placeholder="EMP001"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label for="nama" class="form-label">
                                <i class="bi bi-person me-2"></i>Nama Lengkap
                            </label>
                            <input type="text" id="nama" name="nama" class="form-control"
                                placeholder="Nama Karyawan" required>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope me-2"></i>Email
                            </label>
                            <input type="email" id="email" name="email" class="form-control"
                                placeholder="email@example.com" required>
                        </div>
                        <div class="col-md-6">
                            <label for="telepon" class="form-label">
                                <i class="bi bi-telephone me-2"></i>No. Telepon
                            </label>
                            <input type="tel" id="telepon" name="telepon" class="form-control"
                                placeholder="08123456789">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="jabatan" class="form-label">
                                <i class="bi bi-briefcase me-2"></i>Jabatan
                            </label>
                            <input type="text" id="jabatan" name="jabatan" class="form-control" placeholder="Staff IT">
                        </div>
                        <div class="col-md-6">
                            <label for="divisi" class="form-label">
                                <i class="bi bi-building me-2"></i>Divisi
                            </label>
                            <select id="divisi" name="divisi" class="form-select">
                                <option value="">Pilih Divisi</option>
                                <option value="IT">IT</option>
                                <option value="HR">HR</option>
                                <option value="Finance">Finance</option>
                                <option value="Marketing">Marketing</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="laki-laki"
                                {{ old('jenis_kelamin', $data->jenis_kelamin ?? '') == 'laki-laki' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="perempuan"
                                {{ old('jenis_kelamin', $data->jenis_kelamin ?? '') == 'perempuan' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>

                        @error('jenis_kelamin')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label">
                            <i class="bi bi-toggle-on me-2"></i>Status
                        </label>
                        <select id="status" name="status" class="form-select">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-check-circle me-2"></i>Simpan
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

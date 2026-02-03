@extends('admin.layout.app')

@section('title', 'Edit Hari Libur')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Edit Hari Libur</h1>
        <p class="page-subtitle">Ubah informasi hari libur</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-pencil-square me-2"></i>Form Edit Hari Libur
                </h5>

                <form>
                    <div class="mb-4">
                        <label for="tanggal" class="form-label">
                            <i class="bi bi-calendar-event me-2"></i>Tanggal
                        </label>
                        <input type="date" id="tanggal" class="form-control" value="2026-01-01" required>
                    </div>

                    <div class="mb-4">
                        <label for="keterangan" class="form-label">
                            <i class="bi bi-chat-text me-2"></i>Keterangan
                        </label>
                        <input type="text" id="keterangan" class="form-control" value="Tahun Baru" required>
                    </div>

                    <div class="mb-4">
                        <label for="jenis" class="form-label">
                            <i class="bi bi-tag me-2"></i>Jenis Libur
                        </label>
                        <select id="jenis" class="form-select" required>
                            <option value="nasional" selected>Libur Nasional</option>
                            <option value="perusahaan">Libur Perusahaan</option>
                        </select>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-success-custom">
                            <i class="bi bi-check-circle me-2"></i>Update
                        </button>
                        <a href="{{ route('admin.hariLibur') }}" class="btn btn-secondary-custom">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

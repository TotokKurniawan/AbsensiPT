@extends('admin.layout.app')

@section('title', 'Tambah Hari Libur')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Tambah Hari Libur</h1>
        <p class="page-subtitle">Tambahkan hari libur atau tanggal merah baru</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-calendar-plus me-2"></i>Form Tambah Hari Libur
                </h5>

                <form action="{{ route('admin.hariLibur.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="tanggal" class="form-label">
                            <i class="bi bi-calendar-event me-2"></i>Tanggal
                        </label>
                        <input type="date" id="tanggal" name="tanggal" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label for="keterangan" class="form-label">
                            <i class="bi bi-chat-text me-2"></i>Keterangan
                        </label>
                        <input type="text" id="keterangan" name="keterangan" class="form-control" placeholder="Contoh: Tahun Baru"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="jenis" class="form-label">
                            <i class="bi bi-tag me-2"></i>Jenis Libur
                        </label>
                        <select id="jenis" name="jenis" class="form-select" required>
                            <option value="">Pilih Jenis</option>
                            <option value="nasional">Libur Nasional</option>
                            <option value="perusahaan">Libur Perusahaan</option>
                        </select>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-check-circle me-2"></i>Simpan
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

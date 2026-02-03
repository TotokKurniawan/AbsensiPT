@extends('karyawan.layout.app')

@section('title', 'Pengajuan')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Pengajuan Izin / Cuti</h1>
        <p class="page-subtitle">Ajukan permohonan izin, sakit, atau cuti Anda</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-file-earmark-plus me-2"></i>Form Pengajuan Baru
                </h5>

                <form method="POST" action="#">
                    @csrf

                    <div class="mb-4">
                        <label for="jenis" class="form-label">
                            <i class="bi bi-tag me-2"></i>Jenis Pengajuan
                        </label>
                        <select id="jenis" name="jenis" class="form-select" required>
                            <option value="">Pilih Jenis Pengajuan</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="cuti">Cuti</option>
                        </select>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="tanggal_mulai" class="form-label">
                                <i class="bi bi-calendar-event me-2"></i>Tanggal Mulai
                            </label>
                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_selesai" class="form-label">
                                <i class="bi bi-calendar-check me-2"></i>Tanggal Selesai
                            </label>
                            <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="alasan" class="form-label">
                            <i class="bi bi-chat-text me-2"></i>Alasan / Keterangan
                        </label>
                        <textarea id="alasan" name="alasan" class="form-control" rows="5"
                            placeholder="Jelaskan alasan pengajuan Anda..." required></textarea>
                        <small style="color: var(--text-secondary);">Minimal 20 karakter</small>
                    </div>

                    <div class="mb-4">
                        <label for="file" class="form-label">
                            <i class="bi bi-paperclip me-2"></i>Lampiran (Opsional)
                        </label>
                        <input type="file" id="file" name="file" class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png">
                        <small style="color: var(--text-secondary);">
                            Format: PDF, JPG, PNG | Maksimal: 2MB
                        </small>
                    </div>

                    <div class="alert"
                        style="
                    background: rgba(0, 168, 255, 0.1);
                    border: 1px solid rgba(0, 168, 255, 0.2);
                    border-radius: 12px;
                    padding: 1rem;
                    margin-bottom: 1.5rem;
                ">
                        <i class="bi bi-info-circle me-2" style="color: var(--info);"></i>
                        <span style="color: var(--text-secondary); font-size: 0.9rem;">
                            Pengajuan Anda akan diproses dalam 1x24 jam. Pastikan semua informasi yang Anda masukkan sudah
                            benar.
                        </span>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn-custom btn-primary-custom">
                            <i class="bi bi-send me-2"></i>
                            Kirim Pengajuan
                        </button>
                        <button type="reset" class="btn-custom"
                            style="
                        background: transparent;
                        border: 2px solid var(--border);
                        color: var(--text-primary);
                    ">
                            <i class="bi bi-arrow-clockwise me-2"></i>
                            Reset Form
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="custom-card mb-3">
                <h6 class="mb-3" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-info-circle me-2"></i>Informasi Pengajuan
                </h6>
                <div class="info-item mb-3"
                    style="
                padding-bottom: 1rem;
                border-bottom: 1px solid var(--border);
            ">
                    <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">
                        Sisa Jatah Cuti
                    </div>
                    <div style="color: var(--text-primary); font-weight: 600; font-size: 1.25rem;">
                        10 Hari
                    </div>
                </div>
                <div class="info-item mb-3"
                    style="
                padding-bottom: 1rem;
                border-bottom: 1px solid var(--border);
            ">
                    <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">
                        Pengajuan Pending
                    </div>
                    <div style="color: var(--warning); font-weight: 600; font-size: 1.25rem;">
                        2 Pengajuan
                    </div>
                </div>
                <div class="info-item">
                    <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">
                        Pengajuan Disetujui
                    </div>
                    <div style="color: var(--success); font-weight: 600; font-size: 1.25rem;">
                        15 Pengajuan
                    </div>
                </div>
            </div>

            <div class="custom-card">
                <h6 class="mb-3" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-list-check me-2"></i>Panduan Pengajuan
                </h6>
                <ul
                    style="
                color: var(--text-secondary);
                font-size: 0.875rem;
                line-height: 1.8;
                padding-left: 1.25rem;
            ">
                    <li>Ajukan minimal H-2 untuk izin/cuti</li>
                    <li>Untuk sakit, lampirkan surat dokter</li>
                    <li>Cuti tahunan maksimal 12 hari/tahun</li>
                    <li>Pengajuan akan direview atasan</li>
                    <li>Notifikasi akan dikirim via email</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-clock-history me-2"></i>Riwayat Pengajuan Terakhir
                </h5>
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Tanggal Pengajuan</th>
                                <th>Jenis</th>
                                <th>Periode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>30 Jan 2026</td>
                                <td><span class="badge-custom badge-info">Izin</span></td>
                                <td>02 Feb - 02 Feb 2026</td>
                                <td><span class="badge-custom badge-warning">Pending</span></td>
                                <td>
                                    <button class="btn btn-sm"
                                        style="
                                    background: rgba(0, 102, 255, 0.1);
                                    color: var(--primary);
                                    border: none;
                                    padding: 0.375rem 0.75rem;
                                    border-radius: 8px;
                                    font-size: 0.85rem;
                                ">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>25 Jan 2026</td>
                                <td><span class="badge-custom badge-success">Cuti</span></td>
                                <td>28 Jan - 30 Jan 2026</td>
                                <td><span class="badge-custom badge-success">Disetujui</span></td>
                                <td>
                                    <button class="btn btn-sm"
                                        style="
                                    background: rgba(0, 102, 255, 0.1);
                                    color: var(--primary);
                                    border: none;
                                    padding: 0.375rem 0.75rem;
                                    border-radius: 8px;
                                    font-size: 0.85rem;
                                ">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>20 Jan 2026</td>
                                <td><span class="badge-custom badge-danger">Sakit</span></td>
                                <td>21 Jan - 21 Jan 2026</td>
                                <td><span class="badge-custom badge-success">Disetujui</span></td>
                                <td>
                                    <button class="btn btn-sm"
                                        style="
                                    background: rgba(0, 102, 255, 0.1);
                                    color: var(--primary);
                                    border: none;
                                    padding: 0.375rem 0.75rem;
                                    border-radius: 8px;
                                    font-size: 0.85rem;
                                ">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

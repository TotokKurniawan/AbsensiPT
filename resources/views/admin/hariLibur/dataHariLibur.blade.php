@extends('admin.layout.app')

@section('title', 'Data Hari Libur')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Data Hari Libur</h1>
        <p class="page-subtitle">Kelola hari libur dan tanggal merah perusahaan</p>
    </div>

    <div class="custom-card mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 style="color: var(--text-primary); font-weight: 600; margin: 0;">
                <i class="bi bi-calendar-x me-2"></i>Daftar Hari Libur
            </h5>
            <a href="{{ route('admin.formHariLibur') }}" class="btn btn-primary-custom w-100 w-sm-auto">
                <i class="bi bi-plus-circle me-2"></i>Tambah Hari Libur
            </a>
        </div>
    </div>

    <div class="custom-card">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Hari</th>
                        <th>Keterangan</th>
                        <th>Jenis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($hariLibur as $item)
                        <tr>
                            <td style="color: var(--text-primary); font-weight: 500;">
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l') }}
                            </td>

                            <td style="color: var(--text-primary); font-weight: 500;">
                                {{ $item->keterangan }}
                            </td>

                            <td>
                                <span class="badge-custom badge-danger">{{ $item->jenis }}</span>
                            </td>

                            <td>
                                <a href="{{ route('admin.formEditHariLibur', $item->id) }}"
                                    class="btn btn-sm btn-warning-custom">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>


                                <form action="{{ route('admin.hariLibur.delete', $item->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button" class="btn btn-sm btn-danger-custom"
                                        onclick="confirmDelete(this)">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>

                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada data hari libur
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
@endsection

@extends('karyawan.layout.app')

@section('title', 'Profile')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Profile</h1>
        <p class="page-subtitle">Kelola informasi pribadi dan keamanan akun Anda</p>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="custom-card text-center">
                <div class="profile-avatar mb-3">
                    <div
                        style="
                    width: 120px;
                    height: 120px;
                    border-radius: 50%;
                    background: linear-gradient(135deg, var(--primary), var(--accent));
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto;
                    font-family: 'Archivo Black', sans-serif;
                    font-size: 3rem;
                    color: white;
                    position: relative;
                    overflow: hidden;
                ">
                        <span>{{ strtoupper(collect(explode(' ', $karyawan->nama))->map(fn($n) => $n[0])->join('')) }}
                        </span>
                        <input type="file" id="avatarUpload" style="display: none;" accept="image/*">
                    </div>
                </div>
                <h5 style="color: var(--text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                    {{ $karyawan->nama }}
                </h5>
                <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 1rem;">
                    <i class="bi bi-envelope me-2"></i>{{ $karyawan->email }}
                </p>
                <div class="profile-info" style="text-align: left;">
                    <div class="info-row"
                        style="
                    display: flex;
                    justify-content: space-between;
                    padding: 0.75rem 0;
                    border-bottom: 1px solid var(--border);
                ">
                        <span style="color: var(--text-secondary); font-size: 0.875rem;">
                            <i class="bi bi-person-badge me-2"></i>ID Karyawan
                        </span>
                        <strong style="color: var(--text-primary);">{{ $karyawan->id }}</strong>
                    </div>
                    <div class="info-row"
                        style="
                    display: flex;
                    justify-content: space-between;
                    padding: 0.75rem 0;
                    border-bottom: 1px solid var(--border);
                ">
                        <span style="color: var(--text-secondary); font-size: 0.875rem;">
                            <i class="bi bi-building me-2"></i>Divisi
                        </span>
                        <strong style="color: var(--text-primary);">{{ $karyawan->divisi }}</strong>
                    </div>
                    <div class="info-row"
                        style="
                    display: flex;
                    justify-content: space-between;
                    padding: 0.75rem 0;
                    border-bottom: 1px solid var(--border);
                ">
                        <span style="color: var(--text-secondary); font-size: 0.875rem;">
                            <i class="bi bi-briefcase me-2"></i>Jabatan
                        </span>
                        <strong style="color: var(--text-primary);">{{ $karyawan->jabatan }}</strong>
                    </div>
                    <div class="info-row"
                        style="
                    display: flex;
                    justify-content: space-between;
                    padding: 0.75rem 0;
                ">
                        <span style="color: var(--text-secondary); font-size: 0.875rem;">
                            <i class="bi bi-calendar-event me-2"></i>Bergabung
                        </span>
                        <strong
                            style="color: var(--text-primary);">{{ \Carbon\Carbon::parse($karyawan->created_at)->translatedFormat('d M Y') }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="custom-card mb-4">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-person-circle me-2"></i>Informasi Pribadi
                </h5>
                <form action="{{ route('karyawan.profile-update', $karyawan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="nama_lengkap" class="form-label">
                                <i class="bi bi-person me-2"></i>Nama Lengkap
                            </label>
                            <input type="text" name="nama" class="form-control"
                                value="{{ old('nama', $karyawan->nama) }}">

                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope me-2"></i>Email
                            </label>
                            <input type="text" readonly name="email" class="form-control"
                                value="{{ old('email', $karyawan->user->email ?? '-') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="telepon" class="form-label">
                                <i class="bi bi-telephone me-2"></i>No. Telepon
                            </label>
                            <input type="tel" name="telepon" id="telepon" class="form-control"
                                value="{{ old('telepon', $karyawan->no_hp) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_lahir" class="form-label">
                                <i class="bi bi-calendar3 me-2"></i>Tanggal Lahir
                            </label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                                value="{{ old('tanggal_lahir', $karyawan->tanggal_lahir) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">
                            <i class="bi bi-geo-alt me-2"></i>Alamat
                        </label>
                        <textarea name="alamat" id="alamat" class="form-control" rows="3" required>{{ old('alamat', $karyawan->alamat) }}</textarea>
                    </div>

                    <button type="submit" class="btn-custom btn-primary-custom">
                        <i class="bi bi-check-circle me-2"></i>
                        Simpan Perubahan
                    </button>
                </form>
            </div>

            <div class="custom-card">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-shield-lock me-2"></i>Keamanan Akun
                </h5>
                <form action="{{ route('karyawan.update-password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-lock me-2"></i>Password Lama
                        </label>
                        <input type="password" name="password_lama" id="password_lama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-key me-2"></i>Password Baru
                        </label>
                        <input type="password" name="password_baru" id="password_baru" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-check-circle me-2"></i>Konfirmasi Password Baru
                        </label>
                        <input type="password" name="password_baru_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn-custom btn-success-custom">
                        <i class="bi bi-shield-check me-2"></i>
                        Update Password
                    </button>
                </form>

            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const btn = field.nextElementSibling;
            const icon = btn.querySelector('i');

            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        // Password strength indicator
        document.getElementById('password_baru')?.addEventListener('input', function(e) {
            const password = e.target.value;
            const strengthBar = document.getElementById('passwordStrength');
            let strength = 0;

            if (password.length >= 8) strength += 25;
            if (password.match(/[a-z]/)) strength += 25;
            if (password.match(/[A-Z]/)) strength += 25;
            if (password.match(/[0-9]/)) strength += 15;
            if (password.match(/[^a-zA-Z0-9]/)) strength += 10;

            strengthBar.style.width = strength + '%';
        });
    </script>
@endsection

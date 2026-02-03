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
                        <span>NK</span>
                        <input type="file" id="avatarUpload" style="display: none;" accept="image/*">
                        <label for="avatarUpload"
                            style="
                        position: absolute;
                        bottom: 0;
                        left: 0;
                        right: 0;
                        background: rgba(0, 0, 0, 0.7);
                        color: white;
                        padding: 0.5rem;
                        cursor: pointer;
                        font-size: 0.75rem;
                        font-family: 'DM Sans', sans-serif;
                        font-weight: 500;
                    ">
                            <i class="bi bi-camera"></i> Ubah
                        </label>
                    </div>
                </div>
                <h5 style="color: var(--text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                    Nama Karyawan
                </h5>
                <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 1rem;">
                    <i class="bi bi-envelope me-2"></i>email@email.com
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
                        <strong style="color: var(--text-primary);">K-12345</strong>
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
                        <strong style="color: var(--text-primary);">IT Department</strong>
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
                        <strong style="color: var(--text-primary);">Staff</strong>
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
                        <strong style="color: var(--text-primary);">01 Jan 2024</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="custom-card mb-4">
                <h5 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-person-circle me-2"></i>Informasi Pribadi
                </h5>
                <form>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="nama_lengkap" class="form-label">
                                <i class="bi bi-person me-2"></i>Nama Lengkap
                            </label>
                            <input type="text" id="nama_lengkap" class="form-control" value="Nama Karyawan" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope me-2"></i>Email
                            </label>
                            <input type="email" id="email" class="form-control" value="email@email.com" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="telepon" class="form-label">
                                <i class="bi bi-telephone me-2"></i>No. Telepon
                            </label>
                            <input type="tel" id="telepon" class="form-control" value="08123456789" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_lahir" class="form-label">
                                <i class="bi bi-calendar3 me-2"></i>Tanggal Lahir
                            </label>
                            <input type="date" id="tanggal_lahir" class="form-control" value="1990-01-01" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">
                            <i class="bi bi-geo-alt me-2"></i>Alamat
                        </label>
                        <textarea id="alamat" class="form-control" rows="3" required>Jl. Contoh No. 123, Jakarta</textarea>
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

                <form>
                    <div class="alert mb-4"
                        style="
                    background: rgba(255, 184, 0, 0.1);
                    border: 1px solid rgba(255, 184, 0, 0.2);
                    border-radius: 12px;
                    padding: 1rem;
                ">
                        <i class="bi bi-info-circle me-2" style="color: var(--warning);"></i>
                        <span style="color: var(--text-secondary); font-size: 0.9rem;">
                            Password terakhir diubah: <strong style="color: var(--text-primary);">15 Januari 2026</strong>
                        </span>
                    </div>

                    <div class="mb-3">
                        <label for="password_lama" class="form-label">
                            <i class="bi bi-lock me-2"></i>Password Lama
                        </label>
                        <div class="input-group">
                            <input type="password" id="password_lama" class="form-control"
                                placeholder="Masukkan password lama">
                            <button class="btn" type="button" onclick="togglePassword('password_lama')"
                                style="
                                    background: var(--bg-card);
                                    border: 2px solid var(--border);
                                    border-left: none;
                                    color: var(--text-secondary);
                                    border-radius: 0 12px 12px 0;
                                ">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password_baru" class="form-label">
                            <i class="bi bi-key me-2"></i>Password Baru
                        </label>
                        <div class="input-group">
                            <input type="password" id="password_baru" class="form-control"
                                placeholder="Masukkan password baru">
                            <button class="btn" type="button" onclick="togglePassword('password_baru')"
                                style="
                                    background: var(--bg-card);
                                    border: 2px solid var(--border);
                                    border-left: none;
                                    color: var(--text-secondary);
                                    border-radius: 0 12px 12px 0;
                                ">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <small style="color: var(--text-secondary);">
                            Minimal 8 karakter, kombinasi huruf besar, kecil, angka, dan simbol
                        </small>
                    </div>

                    <div class="mb-4">
                        <label for="password_konfirmasi" class="form-label">
                            <i class="bi bi-check-circle me-2"></i>Konfirmasi Password Baru
                        </label>
                        <div class="input-group">
                            <input type="password" id="password_konfirmasi" class="form-control"
                                placeholder="Ketik ulang password baru">
                            <button class="btn" type="button" onclick="togglePassword('password_konfirmasi')"
                                style="
                                    background: var(--bg-card);
                                    border: 2px solid var(--border);
                                    border-left: none;
                                    color: var(--text-secondary);
                                    border-radius: 0 12px 12px 0;
                                ">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="password-strength mb-4">
                        <div style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">
                            Kekuatan Password:
                        </div>
                        <div class="progress" style="height: 8px; background: var(--border); border-radius: 4px;">
                            <div class="progress-bar"
                                style="
                            width: 0%;
                            background: linear-gradient(90deg, var(--danger), var(--warning), var(--success));
                            border-radius: 4px;
                            transition: width 0.3s ease;
                        "
                                id="passwordStrength"></div>
                        </div>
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

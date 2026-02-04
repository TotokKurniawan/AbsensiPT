<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Modern Auth</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=DM+Sans:wght@400;500;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #0066FF;
            --primary-dark: #0052CC;
            --accent: #FF3366;
            --bg-dark: #0A0E27;
            --bg-card: #12172E;
            --text-primary: #FFFFFF;
            --text-secondary: #A0AEC0;
            --border: #1E2542;
            --success: #00D9A3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-container {
            position: fixed;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .bg-gradient {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.3;
            animation: float 20s infinite ease-in-out;
        }

        .bg-gradient-1 {
            background: var(--primary);
            top: -200px;
            left: -200px;
            animation-delay: 0s;
        }

        .bg-gradient-2 {
            background: var(--accent);
            bottom: -200px;
            right: -200px;
            animation-delay: -5s;
        }

        .bg-gradient-3 {
            background: var(--success);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -10s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(50px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-30px, 30px) scale(0.9);
            }
        }

        /* Main Container */
        .container {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        /* Auth Card */
        .auth-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 24px;
            width: 100%;
            max-width: 440px;
            padding: 3rem;
            position: relative;
            backdrop-filter: blur(20px);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 24px 24px 0 0;
        }

        /* Logo */
        .logo {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Archivo Black', sans-serif;
            font-size: 14px;
            padding: 12px 20px;
            margin-bottom: 2rem;
            animation: logoReveal 0.8s ease-out 0.2s backwards;
            text-align: center;
            line-height: 1.2;
        }

        @keyframes logoReveal {
            from {
                opacity: 0;
                transform: scale(0.8) rotate(-10deg);
            }

            to {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        /* Headings */
        h1 {
            font-family: 'Archivo Black', sans-serif;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--text-primary), var(--text-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeIn 0.6s ease-out 0.3s backwards;
        }

        p.subtitle {
            color: var(--text-secondary);
            margin-bottom: 2rem;
            animation: fadeIn 0.6s ease-out 0.4s backwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
            animation: fadeIn 0.6s ease-out backwards;
        }

        .form-group:nth-child(1) {
            animation-delay: 0.5s;
        }

        .form-group:nth-child(2) {
            animation-delay: 0.6s;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-primary);
            font-size: 0.875rem;
        }

        .input-wrapper {
            position: relative;
        }

        input {
            width: 100%;
            padding: 0.875rem 1rem;
            background: var(--bg-dark);
            border: 2px solid var(--border);
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 1rem;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 102, 255, 0.1);
        }

        input::placeholder {
            color: var(--text-secondary);
        }

        /* Password Toggle */
        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            padding: 0.5rem;
            transition: color 0.3s ease;
        }

        .toggle-password:hover {
            color: var(--text-primary);
        }

        /* Checkbox */
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: var(--primary);
        }

        .checkbox-group label {
            margin: 0;
            cursor: pointer;
            font-size: 0.875rem;
        }

        /* Buttons */
        .btn {
            width: 100%;
            padding: 1rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 20px rgba(0, 102, 255, 0.3);
            animation: fadeIn 0.6s ease-out 0.8s backwards;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 30px rgba(0, 102, 255, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        /* Links */
        .link-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            animation: fadeIn 0.6s ease-out 0.7s backwards;
        }

        a {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        a:hover::after {
            width: 100%;
        }

        /* Responsive */
        @media (max-width: 640px) {
            .auth-card {
                padding: 2rem 1.5rem;
            }

            h1 {
                font-size: 1.75rem;
            }
        }

        .swal-glass {
            background: rgba(18, 23, 46, 0.9) !important;
            backdrop-filter: blur(12px);
            border-radius: 20px !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .swal-title {
            font-family: 'Archivo Black', sans-serif;
            letter-spacing: 0.5px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <div class="bg-container">
        <div class="bg-gradient bg-gradient-1"></div>
        <div class="bg-gradient bg-gradient-2"></div>
        <div class="bg-gradient bg-gradient-3"></div>
    </div>

    <div class="container">
        <div class="auth-card">
            <div class="logo">PT PRIMA BINTANG PERKASA</div>
            <h1>Selamat Datang</h1>
            <p class="subtitle">Masuk ke akun Anda untuk melanjutkan</p>

            <form id="loginForm">
                @csrf
                <div class="form-group">
                    <label for="login">Email atau Username</label>
                    <input type="text" name="login" id="login" placeholder="Masukkan email atau username"
                        required>
                </div>


                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            👁️
                        </button>
                    </div>
                </div>

                <div class="link-group">
                    <div class="checkbox-group">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('forgot.password') }}">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn-primary">Masuk</button>
            </form>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        function togglePassword() {
            const field = document.getElementById('password');
            const button = document.querySelector('.toggle-password');

            if (field.type === 'password') {
                field.type = 'text';
                button.textContent = '🔒';
            } else {
                field.type = 'password';
                button.textContent = '👁️';
            }
        }

        // Add floating animation to background gradients on mouse move
        document.addEventListener('mousemove', (e) => {
            const gradients = document.querySelectorAll('.bg-gradient');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;

            gradients.forEach((gradient, index) => {
                const speed = (index + 1) * 0.5;
                const xOffset = (x - 0.5) * 50 * speed;
                const yOffset = (y - 0.5) * 50 * speed;

                gradient.style.transform = `translate(${xOffset}px, ${yOffset}px)`;
            });
        });
    </script>
</body>
<script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const btn = form.querySelector('button[type="submit"]');
        const formData = new FormData(form);

        // loading state tombol
        btn.disabled = true;
        btn.innerHTML = '⏳ Memverifikasi...';

        fetch("{{ route('login.process') }}", {
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = 'Masuk';

                if (data.status === 'success') {
                    Swal.fire({
                        title: 'Login Berhasil 🎉',
                        html: `
                    <p style="margin-top:8px;font-size:15px;">
                        Selamat datang kembali,<br>
                        <b>siap melanjutkan aktivitas 🚀</b>
                    </p>
                `,
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1800,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'swal-glass',
                            title: 'swal-title'
                        },
                        showClass: {
                            popup: 'animate__animated animate__zoomIn'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__zoomOut'
                        }
                    }).then(() => {
                        if (data.role === 'admin') {
                            window.location.href = "{{ route('admin.dashboard') }}";
                        } else {
                            window.location.href = "{{ route('karyawan.dashboard') }}";
                        }
                    });

                } else {
                    showError(data.message);
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = 'Masuk';
                showError('Terjadi kesalahan server');
            });
    });

    function showError(message) {
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal 😢',
            text: message,
            confirmButtonText: 'Coba Lagi',
            confirmButtonColor: '#FF3366',
            showClass: {
                popup: 'animate__animated animate__shakeX'
            }
        });
    }
</script>


</html>

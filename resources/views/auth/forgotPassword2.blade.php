<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Modern Auth</title>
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

        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            animation: fadeIn 0.6s ease-out 0.1s backwards;
        }

        .back-button:hover {
            color: var(--primary);
        }

        .back-button::before {
            content: '←';
            font-size: 1.2rem;
        }

        /* Logo */
        .logo {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Archivo Black', sans-serif;
            font-size: 24px;
            margin-bottom: 2rem;
            animation: logoReveal 0.8s ease-out 0.2s backwards;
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
            line-height: 1.6;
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

        /* Success Message */
        .success-message {
            background: rgba(0, 217, 163, 0.1);
            border: 1px solid var(--success);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            color: var(--success);
            display: none;
            align-items: center;
            gap: 0.75rem;
            animation: slideDown 0.4s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-message.show {
            display: flex;
        }

        .success-icon {
            width: 24px;
            height: 24px;
            background: var(--success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-weight: bold;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
            animation: fadeIn 0.6s ease-out 0.5s backwards;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-primary);
            font-size: 0.875rem;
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
            animation: fadeIn 0.6s ease-out 0.6s backwards;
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

        .btn-secondary {
            background: transparent;
            border: 2px solid var(--border);
            color: var(--text-primary);
            margin-top: 1rem;
            animation: fadeIn 0.6s ease-out 0.7s backwards;
        }

        .btn-secondary:hover {
            border-color: var(--primary);
            background: rgba(0, 102, 255, 0.1);
        }

        /* Footer Text */
        .footer-text {
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-top: 2rem;
            animation: fadeIn 0.6s ease-out 0.8s backwards;
        }

        .footer-text a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            position: relative;
            transition: all 0.3s ease;
        }

        .footer-text a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        .footer-text a:hover::after {
            width: 100%;
        }

        /* Info Box */
        .info-box {
            background: rgba(0, 102, 255, 0.1);
            border: 1px solid rgba(0, 102, 255, 0.3);
            border-radius: 12px;
            padding: 1rem;
            margin-top: 1.5rem;
            color: var(--text-secondary);
            font-size: 0.875rem;
            line-height: 1.6;
            animation: fadeIn 0.6s ease-out 0.9s backwards;
        }

        .info-box strong {
            color: var(--text-primary);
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
            <a href={{ route('login') }} class="back-button">Kembali ke login</a>

            <div class="logo">A</div>
            <h1>Lupa Password?</h1>
            <p class="subtitle">Masukkan email Anda dan kami akan mengirimkan link untuk reset password</p>

            <div id="successMessage" class="success-message">
                <div class="success-icon">✓</div>
                <span>Link reset password telah dikirim ke email Anda!</span>
            </div>
            <form id="resetForm" method="POST" action="{{ route('forgot.reset') }}">
                @csrf

                <h2>Reset Password</h2>

                <input type="hidden" name="user_id" value="{{ $user->id }}">

                <input type="password" name="password" placeholder="Password Baru" required>
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>

                @error('password')
                    <small style="color:red">{{ $message }}</small>
                @enderror

                <button type="submit" class="btn btn-primary" style="margin-top: 15px">Update Password</button>
            </form>



        </div>
    </div>

    <script>
        // Handle Forgot Password Form
        document.getElementById('forgotForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const email = document.getElementById('resetEmail').value;

            console.log('Reset password untuk:', email);

            document.getElementById('successMessage').classList.add('show');

            this.reset();

            setTimeout(() => {
                document.getElementById('successMessage').classList.remove('show');
            }, 5000);
        });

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
    document.getElementById('resetForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const btn = form.querySelector('button[type="submit"]');
        const formData = new FormData(form);

        // loading state
        btn.disabled = true;
        btn.innerHTML = '⏳ Memperbarui...';

        fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: formData
            })
            .then(res => {
                if (!res.ok) throw res;
                return res.json();
            })
            .then(data => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil 🎉',
                    html: `
                <p style="font-size:15px;margin-top:8px">
                    Password Anda berhasil diperbarui.<br>
                    <b>Silakan login kembali 🔐</b>
                </p>
            `,
                    timer: 2200,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    backdrop: `
                rgba(0,0,0,0.75)
            `,
                    customClass: {
                        popup: 'swal-glass',
                        title: 'swal-title'
                    }
                }).then(() => {
                    window.location.href = "{{ route('login') }}";
                });
            })
            .catch(async (err) => {
                let message = 'Terjadi kesalahan';
                if (err.json) {
                    const e = await err.json();
                    message = Object.values(e.errors ?? {})[0]?.[0] ?? message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal 😢',
                    text: message,
                    confirmButtonColor: '#FF3366',
                    showClass: {
                        popup: 'animate__animated animate__shakeX'
                    }
                });
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = 'Update Password';
            });
    });
</script>


</html>

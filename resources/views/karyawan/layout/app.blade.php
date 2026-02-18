<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - PT Prima Bintang Perkasa</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=DM+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #0066FF;
            --primary-dark: #0052CC;
            --accent: #FF3366;
            --bg-dark: #FFFFFF;
            --bg-card: #F8F9FA;
            --bg-sidebar: #FFFFFF;
            --text-primary: #1A202C;
            --text-secondary: #64748B;
            --border: #E2E8F0;
            --success: #00D9A3;
            --warning: #FFB800;
            --danger: #FF3366;
            --info: #00A8FF;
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
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-container {
            position: fixed;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }

        .bg-gradient {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.15;
            animation: float 25s infinite ease-in-out;
        }

        .bg-gradient-1 {
            background: var(--primary);
            top: -200px;
            right: -200px;
            animation-delay: 0s;
        }

        .bg-gradient-2 {
            background: var(--accent);
            bottom: -200px;
            left: -200px;
            animation-delay: -8s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(30px, -30px) scale(1.1);
            }
        }

        /* Main Layout */
        .main-wrapper {
            display: flex;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 3px;
        }

        .sidebar-header {
            padding: 0 1.5rem 2rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 2rem;
        }

        .sidebar-logo {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            padding: 12px 16px;
            border-radius: 12px;
            font-family: 'Archivo Black', sans-serif;
            font-size: 12px;
            text-align: center;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .sidebar-role {
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .sidebar-nav {
            padding: 0 1rem;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem 1rem;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-link i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: var(--primary);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .nav-link:hover {
            color: var(--text-primary);
            background: rgba(0, 102, 255, 0.1);
        }

        .nav-link.active {
            color: var(--text-primary);
            background: linear-gradient(90deg, rgba(0, 102, 255, 0.15), transparent);
        }

        .nav-link.active::before {
            transform: scaleY(1);
        }

        .logout-section {
            padding: 1.5rem 1rem 0;
            margin-top: 2rem;
            border-top: 1px solid var(--border);
        }

        .btn-logout {
            width: 100%;
            padding: 0.875rem;
            background: linear-gradient(135deg, var(--danger), #CC0033);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 51, 102, 0.3);
        }

        /* Content Area */
        .content-wrapper {
            margin-left: 280px;
            flex: 1;
            padding: 2rem;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.4);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 90;
        }

        .top-navbar {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .navbar-title {
            margin: 0;
            font-weight: 600;
            color: var(--text-primary);
            font-size: 1.05rem;
        }

        .sidebar-toggle {
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 12px;
            background: #ffffff;
            color: var(--text-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .sidebar-toggle:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.12);
        }

        .page-header {
            margin-bottom: 2rem;
            animation: slideDown 0.6s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-title {
            font-family: 'Archivo Black', sans-serif;
            font-size: 2rem;
            background: linear-gradient(135deg, var(--text-primary), var(--text-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        /* Cards */
        .custom-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out backwards;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .custom-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
            box-shadow: 0 8px 24px rgba(0, 102, 255, 0.12);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.75rem;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--stat-color);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .stat-card.success::before {
            background: var(--success);
        }

        .stat-card.warning::before {
            background: var(--warning);
        }

        .stat-card.info::before {
            background: var(--info);
        }

        .stat-card.danger::before {
            background: var(--danger);
        }

        .stat-card.secondary::before {
            background: var(--primary);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-card.success .stat-icon {
            background: rgba(0, 217, 163, 0.15);
            color: var(--success);
        }

        .stat-card.warning .stat-icon {
            background: rgba(255, 184, 0, 0.15);
            color: var(--warning);
        }

        .stat-card.info .stat-icon {
            background: rgba(0, 168, 255, 0.15);
            color: var(--info);
        }

        .stat-card.danger .stat-icon {
            background: rgba(255, 51, 102, 0.15);
            color: var(--danger);
        }

        .stat-card.secondary .stat-icon {
            background: rgba(0, 102, 255, 0.15);
            color: var(--primary);
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-family: 'Archivo Black', sans-serif;
            font-size: 2rem;
            color: var(--text-primary);
        }

        /* Form Elements */
        .form-label {
            color: var(--text-primary);
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select {
            background: var(--bg-card);
            border: 2px solid var(--border);
            border-radius: 12px;
            color: var(--text-primary);
            padding: 0.875rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            background: #FFFFFF;
            border-color: var(--primary);
            color: var(--text-primary);
            box-shadow: 0 0 0 4px rgba(0, 102, 255, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: var(--text-secondary);
        }

        /* Buttons */
        .btn-custom {
            padding: 0.875rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-custom::before {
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

        .btn-custom:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 15px rgba(0, 102, 255, 0.3);
        }

        .btn-primary-custom:hover {
            box-shadow: 0 6px 20px rgba(0, 102, 255, 0.4);
        }

        .btn-success-custom {
            background: linear-gradient(135deg, var(--success), #00B386);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 217, 163, 0.3);
        }

        .btn-danger-custom {
            background: linear-gradient(135deg, var(--danger), #CC0033);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 51, 102, 0.3);
        }

        /* Table */
        .table-custom {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .table-custom thead {
            background: rgba(0, 102, 255, 0.1);
        }

        .table-custom th {
            color: var(--text-primary);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 1rem;
            border-bottom: 1px solid var(--border);
        }

        .table-custom td {
            color: var(--text-secondary);
            padding: 1rem;
            border-bottom: 1px solid var(--border);
        }

        .table-custom tbody tr {
            transition: all 0.3s ease;
        }

        .table-custom tbody tr:hover {
            background: rgba(0, 102, 255, 0.05);
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }

        /* Badge */
        .badge-custom {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-success {
            background: rgba(0, 217, 163, 0.2);
            color: var(--success);
        }

        .badge-warning {
            background: rgba(255, 184, 0, 0.2);
            color: var(--warning);
        }

        .badge-info {
            background: rgba(0, 168, 255, 0.2);
            color: var(--info);
        }

        .badge-danger {
            background: rgba(255, 51, 102, 0.2);
            color: var(--danger);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 100;
                width: 260px;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .sidebar-overlay.active {
                opacity: 1;
                visibility: visible;
            }

            .content-wrapper {
                margin-left: 0;
                padding: 1.25rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .top-navbar {
                padding: 0.85rem 1rem;
            }

            .navbar-title {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .page-title {
                font-size: 1.6rem;
            }

            .custom-card {
                padding: 1.25rem;
            }

            .content-wrapper {
                padding: 1rem;
            }

            .content-wrapper .row {
                --bs-gutter-x: 0.75rem;
            }
        }

        /* Animation delays for staggered effects */
        .custom-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .custom-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .custom-card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .custom-card:nth-child(4) {
            animation-delay: 0.4s;
        }
    </style>
</head>

<body>
    <div class="bg-container">
        <div class="bg-gradient bg-gradient-1"></div>
        <div class="bg-gradient bg-gradient-2"></div>
    </div>

    <div class="main-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">PT PRIMA BINTANG PERKASA</div>
                <div class="sidebar-role">Panel Karyawan</div>
            </div>

            <nav class="sidebar-nav">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('karyawan.dashboard') }}"
                            class="nav-link {{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('karyawan.absensi') }}"
                            class="nav-link {{ request()->routeIs('karyawan.absensi') ? 'active' : '' }}">
                            <i class="bi bi-calendar-check"></i>
                            <span>Absensi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('karyawan.pengajuan') }}"
                            class="nav-link {{ request()->routeIs('karyawan.pengajuan') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Pengajuan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('karyawan.riwayat') }}"
                            class="nav-link {{ request()->routeIs('karyawan.riwayat') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Absensi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('karyawan.profile') }}"
                            class="nav-link {{ request()->routeIs('karyawan.profile') ? 'active' : '' }}">
                            <i class="bi bi-person-circle"></i>
                            <span>Profile</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="logout-section">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Content -->
        <main class="content-wrapper">
            <nav class="top-navbar">
                <div class="navbar-left">
                    <button class="sidebar-toggle d-md-none" id="sidebarToggle" type="button" aria-label="Menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <h6 class="navbar-title">@yield('title', 'Dashboard')</h6>
                </div>
            </nav>
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add mouse move effect for background gradients
        document.addEventListener('mousemove', (e) => {
            const gradients = document.querySelectorAll('.bg-gradient');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;

            gradients.forEach((gradient, index) => {
                const speed = (index + 1) * 0.3;
                const xOffset = (x - 0.5) * 30 * speed;
                const yOffset = (y - 0.5) * 30 * speed;

                gradient.style.transform = `translate(${xOffset}px, ${yOffset}px)`;
            });
        });
    </script>
    <script>
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');

        if (toggle && sidebar && overlay) {
            const closeSidebar = () => {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            };

            toggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            });

            overlay.addEventListener('click', closeSidebar);

            sidebar.querySelectorAll('a.nav-link').forEach((link) => {
                link.addEventListener('click', closeSidebar);
            });
        }
    </script>
</body>

</html>

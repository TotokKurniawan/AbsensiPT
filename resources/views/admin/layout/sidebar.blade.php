<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">PT PRIMA BINTANG PERKASA</div>
        <div class="sidebar-role">Admin Panel</div>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.hariLibur') }}"
                    class="nav-link {{ request()->routeIs('admin.hariLibur') || request()->routeIs('admin.formHariLibur') || request()->routeIs('admin.formEditHariLibur') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event"></i>
                    <span>Hari Libur</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.dataKaryawan') }}"
                    class="nav-link {{ request()->routeIs('admin.dataKaryawan') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Data Karyawan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.dataPengajuan') }}"
                    class="nav-link {{ request()->routeIs('admin.dataPengajuan') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Pengajuan Izin</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.dataUser') }}"
                    class="nav-link {{ request()->routeIs('admin.dataUser') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    <span>Data User</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.laporanAbsensi') }}"
                    class="nav-link {{ request()->routeIs('admin.laporanAbsensi') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Laporan Absensi</span>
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

<nav class="top-navbar">
    <div class="navbar-left">
        <div class="d-flex align-items-center gap-2">
            <button class="sidebar-toggle d-md-none" id="sidebarToggle" type="button" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <h5 class="mb-0">
                <i class="bi bi-grid-fill me-2" style="color: var(--primary);"></i>
                @yield('title', 'Dashboard')
            </h5>
        </div>
    </div>

    <div class="navbar-right">
        <div class="user-info">
            <div class="user-avatar">
                A
            </div>
            <div class="user-details">
                <div class="user-name">Admin Utama</div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
    </div>
</nav>

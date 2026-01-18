<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <div class="logo-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <span class="logo-text">SI-INVAPOS</span>
        </div>
        <button class="btn-close-sidebar d-lg-none" id="closeSidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="sidebar-menu">
        <ul class="nav flex-column">

            <!-- Dashboard -->
            <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Users -->
            <li class="nav-item">
                <a href="{{ route('users.index') }}"
                   class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    <span>Users</span>
                </a>
            </li>

            <!-- Kategori Alat -->
            <li class="nav-item">
                <a href="{{ route('kategori.index') }}"
                   class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    <span>Kategori Alat</span>
                </a>
            </li>

            <!-- Data Alat -->
            <li class="nav-item">
                <a href="{{ route('alat.index') }}"
                   class="nav-link {{ request()->routeIs('alat.*') ? 'active' : '' }}">
                    <i class="bi bi-archive"></i>
                    <span>Data Alat</span>
                </a>
            </li>

            <!-- Riwayat  Alat -->
            <li class="nav-item">
                <a href="{{ route('riwayatAlat.index') }}"
                   class="nav-link {{ request()->routeIs('riwayatAlat.*') ? 'active' : '' }}">
                    <i class="bi bi-archive"></i>
                    <span>Riwayat Alat</span>
                </a>
            </li>

            <li class="nav-divider"></li>

            <!-- Logout -->
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link btn-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>

        </ul>
    </div>
</aside>

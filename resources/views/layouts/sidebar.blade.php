<!-- Profile Section -->
<div class="sidebar-profile">
    @if(Auth::check() && Auth::user()->foto)
        <img src="{{ asset('storage/'.Auth::user()->foto) }}"
             class="sidebar-avatar" alt="Foto Profil">
    @else
        <div class="sidebar-avatar-placeholder">
            <i class="bi bi-person-fill"></i>
        </div>
    @endif

    <div class="sidebar-user-info">
        @if(Auth::check())
            <span class="sidebar-greeting">Hi, {{ Auth::user()->nama ?? Auth::user()->username }}</span>
            <span class="sidebar-role">{{ Auth::user()->getRoleNames()->first() ?? 'User' }}</span>
        @else
            <span class="sidebar-greeting">Hi, Guest</span>
            <span class="sidebar-role">Visitor</span>
        @endif
    </div>
</div>

<!-- Navigation -->
<nav class="sidebar-nav">
    <a href="{{ url('/dashboard') }}" class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">
        <i class="bi bi-house-door-fill"></i>
        <span>Dashboard</span>
    </a>

    <!-- Inventaris Gudang -->
    <a href="{{ url('/inventaris') }}" class="sidebar-link {{ request()->is('inventaris*') ? 'active' : '' }}">
        <i class="bi bi-box-seam"></i>
        <span>Inventaris Kelurahan</span>
    </a>

    <!-- Dropdown Ruangan -->
    <div class="sidebar-dropdown">
        <a href="#ruanganMenu" class="sidebar-link d-flex align-items-center" data-bs-toggle="collapse" role="button" aria-expanded="{{ request()->is('ruangan/*') ? 'true' : 'false' }}" aria-controls="ruanganMenu">
            <i class="bi bi-building"></i>
            <span>Ruangan</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="collapse {{ request()->is('ruangan/*') ? 'show' : '' }}" id="ruanganMenu">
            <div class="sidebar-submenu">
                @foreach($sidebarRuangan ?? [] as $ruangan)
                    <a href="{{ url('/ruangan/'.$ruangan->kode) }}"
                    class="sidebar-link {{ request()->is('ruangan/'.$ruangan->kode) ? 'active' : '' }}">
                        {{ $ruangan->nama }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>


    <!-- Menu Peminjaman -->
    <div class="sidebar-dropdown">
        <a href="#peminjamanMenu" class="sidebar-link d-flex align-items-center" 
        data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="peminjamanMenu">
            <i class="bi bi-arrow-left-right"></i>
            <span>Peminjaman</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="collapse {{ request()->is('peminjaman*') || request()->is('peminjaman-person*') ? 'show' : '' }}" id="peminjamanMenu">
            <div class="sidebar-submenu">
                <a href="{{ url('/peminjaman') }}" 
                class="sidebar-link {{ request()->is('peminjaman') || request()->is('peminjaman/*') ? 'active' : '' }}">
                    <i class="bi bi-building me-2"></i>Peminjaman Ruangan
                </a>
                <a href="{{ url('/peminjaman-person') }}" 
                class="sidebar-link {{ request()->is('peminjaman-person') || request()->is('peminjaman-person/*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill me-2"></i>Peminjaman Luar
                </a>
            </div>
        </div>
    </div>


    @if(Auth::check() && Auth::user()->hasRole('Admin'))
        <div class="sidebar-divider"></div>
        <span class="sidebar-section-label">ADMINISTRASI</span>
        <a href="{{ url('/users') }}" class="sidebar-link {{ request()->is('users*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Manajemen User</span>
        </a>
        <a href="{{ url('/roles') }}" class="sidebar-link {{ request()->is('roles*') ? 'active' : '' }}">
            <i class="bi bi-key-fill"></i>
            <span>Role</span>
        </a>
        <a href="{{ url('/permissions') }}" class="sidebar-link {{ request()->is('permissions*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock-fill"></i>
            <span>Permissions</span>
        </a>
    @endif
</nav>

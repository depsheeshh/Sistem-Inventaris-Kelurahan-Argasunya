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
        data-bs-toggle="collapse" role="button" aria-expanded="{{ request()->is('peminjaman*') ? 'true' : 'false' }}" aria-controls="peminjamanMenu">
            <i class="bi bi-arrow-left-right"></i>
            <span>Peminjaman</span>
            @if(($sidebarPendingTotal ?? 0) > 0)
                <span class="badge bg-warning text-dark rounded-pill ms-auto me-1">{{ $sidebarPendingTotal }}</span>
                <i class="bi bi-chevron-down"></i>
            @else
                <i class="bi bi-chevron-down ms-auto"></i>
            @endif
        </a>
        <div class="collapse {{ request()->is('peminjaman*') ? 'show' : '' }}" id="peminjamanMenu">
            <div class="sidebar-submenu">
                <a href="{{ url('/peminjaman') }}"
                class="sidebar-link {{ request()->is('peminjaman') || request()->is('peminjaman/*') ? 'active' : '' }}">
                    <i class="bi bi-building me-1"></i>
                    <span>Peminjaman Ruangan</span>
                    @if(($sidebarPendingRuangan ?? 0) > 0)
                        <span class="badge bg-warning text-dark rounded-pill ms-auto">{{ $sidebarPendingRuangan }}</span>
                    @endif
                </a>
                <a href="{{ url('/peminjaman-person') }}"
                class="sidebar-link {{ request()->is('peminjaman-person') || request()->is('peminjaman-person/*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill me-1"></i>
                    <span>Peminjaman Perorangan</span>
                    @if(($sidebarPendingPerson ?? 0) > 0)
                        <span class="badge bg-warning text-dark rounded-pill ms-auto">{{ $sidebarPendingPerson }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>

    <a href="{{ route('portal.index') }}" target="_blank" class="sidebar-link">
        <i class="bi bi-globe2"></i>
        <span>Portal Publik Warga</span>
    </a>

    @if(Auth::check() && Auth::user()->hasAnyRole(['Admin', 'Lurah']))
        <div class="sidebar-divider"></div>
        <span class="sidebar-section-label">PENGAWASAN</span>
        <a href="{{ route('activity-logs.index') }}" class="sidebar-link {{ request()->is('activity-logs*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat Aktivitas</span>
        </a>
    @endif

    @if(Auth::check() && Auth::user()->hasRole('Admin'))
        <div class="sidebar-divider"></div>
        <span class="sidebar-section-label">ADMINISTRASI</span>
        <a href="{{ route('ruangan.manage') }}" class="sidebar-link {{ request()->is('manajemen-ruangan*') ? 'active' : '' }}">
            <i class="bi bi-door-open-fill"></i>
            <span>Manajemen Ruangan</span>
        </a>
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

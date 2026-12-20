<!-- Topbar -->
        <header class="topbar" id="appTopbar">
            <div class="topbar-left">
                <!-- Hamburger — ALWAYS in topbar, never inside sidebar -->
                <button class="hamburger-btn" id="sidebarToggle" title="Toggle Sidebar" aria-label="Toggle Sidebar">
                    <i class="bi bi-list"></i>
                </button>

                <a class="topbar-brand" href="/dashboard">
                    <i class="bi bi-p-circle-fill"></i>
                    <span>APLIKASI SARPRAS</span>
                </a>
            </div>

            <div class="topbar-right">
                @auth
                <div class="dropdown">
                    <a class="topbar-user dropdown-toggle" href="#" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        @if(Auth::user()->foto)
                            <img src="{{ asset('storage/'.Auth::user()->foto) }}"
                                 width="34" height="34"
                                 style="object-fit:cover; border-radius:8px; border:2px solid #e2e8f0; flex-shrink:0;">
                        @else
                            <i class="bi bi-person-circle"></i>
                        @endif
                        <span class="topbar-username">{{ Auth::user()->nama ?? Auth::user()->username }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-gear me-2"></i> Edit Profil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endauth
            </div>
        </header>
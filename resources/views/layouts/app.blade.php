<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'APLIKASI SARPRAS')</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* =====================
           CSS VARIABLES
        ===================== */
        :root {
            --sidebar-bg: #1a1f2e;
            --sidebar-hover: #252c3e;
            --sidebar-active: #3b5bdb;
            --sidebar-text: #a8b3cf;
            --sidebar-text-bright: #e2e8f0;
            --sidebar-width: 260px;
            --topbar-height: 62px;
            --navbar-bg: #ffffff;
            --body-bg: #f0f2f8;
            --card-bg: #ffffff;
            --primary: #3b5bdb;
            --primary-light: #eef2ff;
            --accent: #4dabf7;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --shadow: 0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(59,91,219,0.07);
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        /* =====================
           SIDEBAR
        ===================== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 300;
            overflow-y: auto;
            overflow-x: hidden;
            /* Sidebar slides in/out using transform */
            transform: translateX(0);
            transition: transform 0.3s ease;
        }

        /*
         * DESKTOP: sidebar-hidden class hides sidebar AND shifts content
         * Applied to <body> by JS toggle button
         */
        body.sidebar-hidden .sidebar {
            transform: translateX(-100%);
        }

        body.sidebar-hidden .topbar {
            left: 0;
        }

        body.sidebar-hidden .main-wrapper {
            margin-left: 0;
        }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: #3a4460; border-radius: 2px; }

        .sidebar-inner {
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: 20px 0;
        }

        /* Profile Section */
        .sidebar-profile {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 12px 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            margin-bottom: 10px;
        }

        .sidebar-avatar {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid rgba(255,255,255,0.12);
            margin-bottom: 10px;
        }

        .sidebar-avatar-placeholder {
            width: 90px;
            height: 90px;
            border-radius: 12px;
            background: linear-gradient(135deg, #3b5bdb, #4dabf7);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            border: 3px solid rgba(255,255,255,0.12);
            flex-shrink: 0;
        }

        .sidebar-avatar-placeholder i { font-size: 2.8rem; color: rgba(255,255,255,0.9); }

        .sidebar-user-info {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .sidebar-greeting {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--sidebar-text-bright);
            display: block;
        }

        .sidebar-role {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 10px;
            background: rgba(59,91,219,0.35);
            color: #93c5fd;
            font-size: 0.72rem;
            font-weight: 500;
            border-radius: 20px;
            letter-spacing: 0.03em;
        }

        /* Navigation */
        .sidebar-nav { flex: 1; padding: 4px 10px; }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 14px;
            border-radius: 10px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 3px;
            transition: all 0.2s ease;
        }

        .sidebar-link i { font-size: 1.05rem; width: 20px; text-align: center; flex-shrink: 0; }
        .sidebar-link:hover { background: var(--sidebar-hover); color: var(--sidebar-text-bright); }
        .sidebar-link.active { background: var(--sidebar-active); color: #fff; box-shadow: 0 2px 8px rgba(59,91,219,0.4); }

        .sidebar-section-label {
            display: block;
            font-size: 0.68rem;
            font-weight: 600;
            color: #4a5578;
            letter-spacing: 0.08em;
            padding: 6px 14px 4px;
            text-transform: uppercase;
        }

        .sidebar-divider { height: 1px; background: rgba(255,255,255,0.06); margin: 8px 10px; }

        /* Sidebar Footer */
        .sidebar-footer { padding: 10px; border-top: 1px solid rgba(255,255,255,0.07); margin-top: auto; }

        .sidebar-logout-btn {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            background: transparent;
            border: none;
            color: #f87171;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .sidebar-logout-btn:hover { background: rgba(239,68,68,0.12); }
        .sidebar-logout-btn i { font-size: 1.05rem; width: 20px; text-align: center; }

        /* Overlay — only used on mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 250;
        }
        .sidebar-overlay.active { display: block; }

        /* =====================
           TOPBAR
        ===================== */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width); /* default: sidebar open */
            right: 0;
            height: var(--topbar-height);
            background: var(--navbar-bg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 200;
            box-shadow: var(--shadow-sm);
            transition: left 0.3s ease;
        }

        .topbar-left { display: flex; align-items: center; gap: 12px; min-width: 0; }

        .hamburger-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: transparent;
            cursor: pointer;
            color: var(--text-main);
            font-size: 1.25rem;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .hamburger-btn:hover { background: var(--primary-light); border-color: var(--primary); color: var(--primary); }

        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 1rem;
            color: var(--primary);
            text-decoration: none;
            white-space: nowrap;
        }

        .topbar-brand i { font-size: 1.3rem; }

        .topbar-right { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 10px;
            transition: background 0.2s;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 500;
            font-size: 0.875rem;
            white-space: nowrap;
        }

        .topbar-user:hover { background: var(--primary-light); color: var(--primary); }
        .topbar-user > i { font-size: 1.25rem; color: var(--primary); }
        .topbar-username { display: inline; }

        .dropdown-menu {
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            padding: 8px;
            min-width: 180px;
        }

        .dropdown-item { border-radius: 8px; padding: 8px 12px; font-size: 0.875rem; color: var(--text-main); transition: background 0.15s; }
        .dropdown-item:hover { background: var(--primary-light); color: var(--primary); }
        .dropdown-item.text-danger:hover { background: #fff5f5; color: #e03131; }
        .dropdown-divider { margin: 6px 0; border-color: var(--border); }

        /* =====================
           MAIN WRAPPER
        ===================== */
        .main-wrapper {
            margin-left: var(--sidebar-width); /* default: sidebar open */
            padding-top: var(--topbar-height);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        .main-content { flex: 1; padding: 28px; }

        /* =====================
           ALERTS
        ===================== */
        .alert { border: none; border-radius: 12px; padding: 14px 16px; font-size: 0.875rem; margin-bottom: 20px; }
        .alert-success { background: #d3f9d8; color: #1a7a2e; }
        .alert-danger  { background: #ffe3e3; color: #c92a2a; }

        /* =====================
           CARDS & COMPONENTS
        ===================== */
        .card { border: 1px solid var(--border); border-radius: 14px; box-shadow: var(--shadow); background: var(--card-bg); }

        .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid var(--border); padding: 16px 20px; font-weight: 600; font-size: 0.95rem; }

        .card-header.bg-primary { background: linear-gradient(135deg, var(--primary), #4c6ef5) !important; color: #fff; border: none; }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid var(--border);
            font-size: 0.875rem;
            padding: 10px 14px;
            color: var(--text-main);
            transition: border 0.2s, box-shadow 0.2s;
        }

        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(59,91,219,0.12); }

        label { font-size: 0.8rem; font-weight: 600; color: var(--text-muted); margin-bottom: 5px; display: block; text-transform: uppercase; letter-spacing: 0.04em; }

        .btn { border-radius: 10px; font-size: 0.875rem; font-weight: 600; padding: 9px 18px; transition: all 0.2s ease; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #3451c7; border-color: #3451c7; box-shadow: 0 4px 12px rgba(59,91,219,0.3); transform: translateY(-1px); }
        .btn-outline-secondary { border-color: var(--border); color: var(--text-muted); }
        .btn-outline-secondary:hover { background: var(--primary-light); border-color: var(--primary); color: var(--primary); transform: translateY(-1px); }
        .btn-sm { padding: 5px 12px; font-size: 0.78rem; }

        .table { font-size: 0.875rem; }
        .table thead th { font-weight: 600; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); border-bottom: 2px solid var(--border); padding: 12px 16px; }
        .table td { padding: 12px 16px; vertical-align: middle; border-bottom: 1px solid var(--border); }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover { background: var(--primary-light); }
        .table-primary { --bs-table-bg: #f5f7ff; --bs-table-color: var(--text-main); }

        .app-footer { background: var(--card-bg); border-top: 1px solid var(--border); padding: 14px 28px; text-align: center; font-size: 0.78rem; color: var(--text-muted); }

        .modal-content { border-radius: 16px; border: 1px solid var(--border); }
        .modal-header { border-radius: 16px 16px 0 0; padding: 16px 20px; border-bottom: 1px solid var(--border); }
        .modal-header.bg-primary { background: linear-gradient(135deg, var(--primary), #4c6ef5) !important; }
        .modal-header.bg-warning { background: linear-gradient(135deg, #f59f00, #fab005) !important; }

        .page-title { font-size: 1.25rem; font-weight: 700; color: var(--text-main); margin-bottom: 4px; }
        .page-subtitle { font-size: 0.825rem; color: var(--text-muted); margin-bottom: 24px; }
        .img-sq { border-radius: 10px; object-fit: cover; }
        .table-responsive { border-radius: 14px; overflow-x: auto; }

        /* =====================
           RESPONSIVE
        ===================== */

        /*
         * TABLET & MOBILE (< 992px):
         * Sidebar becomes an overlay drawer. Topbar & main always full-width.
         * The desktop body.sidebar-hidden rules do NOT apply here
         * because we override with !important below.
         */
        @media (max-width: 991.98px) {
            /* Sidebar always starts off-screen on mobile */
            .sidebar {
                transform: translateX(-100%) !important;
                z-index: 400;
            }

            /* Opened via hamburger tap */
            .sidebar.mobile-open {
                transform: translateX(0) !important;
            }

            /* Topbar & main always full-width, ignore desktop sidebar state */
            .topbar {
                left: 0 !important;
            }

            .main-wrapper {
                margin-left: 0 !important;
            }

            .main-content { padding: 18px 16px; }
            .app-footer { padding: 12px 16px; }
        }

        @media (max-width: 575.98px) {
            .topbar-brand span { display: none; }
            .topbar-username { display: none; }
            .main-content { padding: 14px 12px; }
            .page-title { font-size: 1.05rem; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Overlay — klik untuk tutup di mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="appSidebar">
        <div class="sidebar-inner">
            @include('layouts.sidebar')
        </div>
    </aside>

    <!-- Main Area -->
    <div class="main-wrapper" id="mainWrapper">

        @include('layouts.topbar')

        <!-- Page Content -->
        <main class="main-content">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </main>

        <footer class="app-footer">
            All Rights Reserved | © APLIKASI SARPRAS - 2026
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function () {
            const sidebar   = document.getElementById('appSidebar');
            const overlay   = document.getElementById('sidebarOverlay');
            const toggleBtn = document.getElementById('sidebarToggle');
            const BREAKPOINT = 992;

            function isDesktop() {
                return window.innerWidth >= BREAKPOINT;
            }

            /* ---- DESKTOP: toggle sidebar via body class ---- */
            function desktopToggle() {
                document.body.classList.toggle('sidebar-hidden');
            }

            /* ---- MOBILE: overlay drawer ---- */
            function mobileOpen() {
                sidebar.classList.add('mobile-open');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function mobileClose() {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            /* ---- Main toggle handler ---- */
            toggleBtn.addEventListener('click', function () {
                if (isDesktop()) {
                    desktopToggle();
                } else {
                    sidebar.classList.contains('mobile-open') ? mobileClose() : mobileOpen();
                }
            });

            /* Close drawer when overlay is clicked */
            overlay.addEventListener('click', mobileClose);

            /* On resize desktop → clean up mobile state */
            window.addEventListener('resize', function () {
                if (isDesktop()) {
                    mobileClose();
                }
            });
        })();
    </script>

</body>
</html>

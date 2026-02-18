<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 260px;
            --nav-h: 60px;
            --clr-bg: #f4f6f9;
            --clr-sidebar: #1e293b;
            --clr-sidebar-hover: #334155;
            --clr-sidebar-active: #3b82f6;
            --clr-text: #334155;
            --clr-muted: #94a3b8;
            --radius: .75rem;
            --transition: .25s ease;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--clr-bg);
            color: var(--clr-text);
            overflow-x: hidden;
        }

        a { text-decoration: none; }

        /* ── Sidebar ─────────────────────────────── */
        .sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--clr-sidebar);
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 1045;
            transition: transform var(--transition);
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -.5px;
            display: flex;
            align-items: center;
            gap: .6rem;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-brand i { font-size: 1.4rem; color: var(--clr-sidebar-active); }

        .sidebar-nav {
            list-style: none;
            padding: 1rem 0;
            margin: 0;
            flex: 1;
            overflow-y: auto;
        }
        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .7rem 1.5rem;
            color: var(--clr-muted);
            font-size: .875rem;
            font-weight: 500;
            border-radius: 0;
            transition: all var(--transition);
        }
        .sidebar-nav .nav-link:hover {
            color: #fff;
            background: var(--clr-sidebar-hover);
        }
        .sidebar-nav .nav-link.active {
            color: #fff;
            background: var(--clr-sidebar-active);
        }
        .sidebar-nav .nav-link i { font-size: 1.15rem; width: 22px; text-align: center; }

        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,.08);
            font-size: .8rem;
            color: var(--clr-muted);
        }

        /* ── Topbar ──────────────────────────────── */
        .topbar {
            position: fixed;
            top: 0; right: 0;
            left: var(--sidebar-w);
            height: var(--nav-h);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            z-index: 1040;
            transition: left var(--transition);
        }
        .topbar .btn-toggle {
            display: none;
            border: none;
            background: none;
            font-size: 1.3rem;
            color: var(--clr-text);
            padding: .25rem .5rem;
            margin-right: .75rem;
        }
        .topbar .page-title {
            font-weight: 600;
            font-size: 1.05rem;
            margin: 0;
        }
        .topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .topbar-right .dropdown-toggle::after { display: none; }
        .topbar-right .avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--clr-sidebar-active);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: .85rem;
        }

        /* ── Main Content ────────────────────────── */
        .main-content {
            margin-left: var(--sidebar-w);
            margin-top: var(--nav-h);
            padding: 1.75rem;
            min-height: calc(100vh - var(--nav-h));
            display: flex;
            flex-direction: column;
            transition: margin-left var(--transition);
        }

        /* ── Footer ──────────────────────────────── */
        .main-footer {
            margin-top: auto;
            padding: 1.25rem 0 0;
            text-align: center;
            font-size: .8rem;
            color: var(--clr-muted);
            border-top: 1px solid #e2e8f0;
        }

        /* ── Cards ───────────────────────────────── */
        .card {
            border: 1px solid #e2e8f0;
            border-radius: var(--radius);
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
            background: #fff;
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: .95rem;
        }

        /* ── Table ───────────────────────────────── */
        .table { margin-bottom: 0; }
        .table th {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--clr-muted);
            font-weight: 600;
            border-bottom-width: 1px;
        }
        .table td { vertical-align: middle; font-size: .875rem; }

        /* ── Buttons ─────────────────────────────── */
        .btn { border-radius: .5rem; font-weight: 500; font-size: .875rem; }
        .btn-primary { background: var(--clr-sidebar-active); border-color: var(--clr-sidebar-active); }
        .btn-primary:hover { background: #2563eb; border-color: #2563eb; }

        /* ── Badges ──────────────────────────────── */
        .badge { font-weight: 500; padding: .35em .65em; border-radius: .375rem; }

        /* ── Overlay ─────────────────────────────── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 1044;
        }

        /* ── Responsive ─────────────────────────── */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .sidebar-overlay.show { display: block; }
            .topbar { left: 0; }
            .topbar .btn-toggle { display: inline-flex; }
            .main-content { margin-left: 0; }
        }
    </style>

    @yield('extra-css')
</head>

<body>

    {{-- Sidebar Overlay (mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <a href="/" class="sidebar-brand">
            <i class="bi bi-grid-fill"></i> InventoryApp
        </a>

        <ul class="sidebar-nav">
            <li>
                <a class="nav-link {{ request()->is('/') || request()->is('dashboard') ? 'active' : '' }}" href="/">
                    <i class="bi bi-house"></i> Dashboard
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('products*') ? 'active' : '' }}" href="/products">
                    <i class="bi bi-box-seam"></i> Products
                </a>
            </li>
            {{-- <li>
                <a class="nav-link {{ request()->is('users*') ? 'active' : '' }}" href="/users">
                    <i class="bi bi-people"></i> Users
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('reports*') ? 'active' : '' }}" href="/reports">
                    <i class="bi bi-bar-chart-line"></i> Reports
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('settings*') ? 'active' : '' }}" href="/settings">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </li> --}}
        </ul>

        <div class="sidebar-footer">
            &copy; {{ date('Y') }} Inventory App
        </div>
    </aside>

    {{-- Topbar --}}
    <header class="topbar">
        <button class="btn-toggle" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <h1 class="page-title">@yield('title', 'Dashboard')</h1>

        <div class="topbar-right">
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center gap-2 dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'G', 0, 1)) }}
                    </div>
                    <span class="d-none d-md-inline fw-medium" style="font-size:.875rem">
                        {{ auth()->user()->name ?? 'Guest' }}
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width:180px">
                    <li><a class="dropdown-item" href="/profile"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="/settings"><i class="bi bi-gear me-2"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="main-content">
        @yield('content')

        <footer class="main-footer">
            <p class="mb-2">&copy; {{ date('Y') }} Dapppp &mdash; All rights reserved.</p>
        </footer>
    </main>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(function () {
            // Sidebar toggle (mobile)
            $('#sidebarToggle').on('click', function () {
                $('#sidebar').toggleClass('show');
                $('#sidebarOverlay').toggleClass('show');
            });
            $('#sidebarOverlay').on('click', function () {
                $('#sidebar').removeClass('show');
                $(this).removeClass('show');
            });

            // Bootstrap tooltips
            $('[data-bs-toggle="tooltip"]').each(function () {
                new bootstrap.Tooltip(this);
            });

            // SweetAlert for session messages
            @if(session('success'))
                Swal.fire({ icon: 'success', title: 'Berhasil', text: '{{ session("success") }}', timer: 2500, showConfirmButton: false });
            @endif
            @if(session('error'))
                Swal.fire({ icon: 'error', title: 'Gagal', text: '{{ session("error") }}' });
            @endif
        });
    </script>

    @yield('extra-js')
</body>

</html>

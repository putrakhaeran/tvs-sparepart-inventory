<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — TVS Sparepart System')</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg-body: #090e1a;
            --bg-surface: #0c1322;
            --bg-card: #101826;
            --border-subtle: #1e293b;
            --text-primary: #ffffff;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --accent-red: #ef4444;
            --accent-red-hover: #dc2626;
            --accent-green: #10b981;
            --accent-blue: #3b82f6;
            --accent-amber: #f59e0b;
            --accent-rose: #f43f5e;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background-color: var(--bg-surface);
            border-right: 1px solid var(--border-subtle);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 40;
            transition: transform 0.2s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 1rem 1.05rem;
            border-bottom: 1px solid var(--border-subtle);
            text-decoration: none;
            color: inherit;
        }

        .brand-logo-img {
            height: 14px;
            width: auto;
            display: block;
            object-fit: contain;
            flex-shrink: 0;
            filter: drop-shadow(0 1px 4px rgba(0, 0, 0, 0.45));
        }

        .brand-text-wrap {
            min-width: 0;
        }

        .brand-text-title {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: #e2e8f0;
            white-space: nowrap;
            line-height: 1.2;
        }

        .brand-text-title .accent {
            color: var(--accent-red);
        }

        .brand-text-sub {
            font-size: 0.62rem;
            color: var(--text-muted);
            white-space: nowrap;
            margin-top: 2px;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0.75rem;
        }

        .nav-section-label {
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            padding: 0.85rem 0.75rem 0.45rem;
            text-transform: uppercase;
        }

        .nav-section-label:first-child {
            padding-top: 0.25rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.7rem;
            padding: 0.65rem 0.8rem;
            border-radius: 8px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 500;
            margin-bottom: 0.2rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .nav-link-left {
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }

        .nav-link svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #ffffff;
        }

        .nav-link.is-active {
            background-color: rgba(239, 68, 68, 0.15);
            color: #ffffff;
            border: 1px solid rgba(239, 68, 68, 0.35);
        }

        .nav-link.is-active svg {
            color: var(--accent-red);
        }

        .nav-link.is-disabled {
            opacity: 0.55;
            cursor: default;
        }

        .nav-badge-soon {
            font-size: 0.62rem;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 999px;
            background-color: rgba(148, 163, 184, 0.14);
            color: var(--text-secondary);
        }

        .sidebar-footer {
            border-top: 1px solid var(--border-subtle);
            padding: 0.9rem 1rem 1rem;
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            margin-bottom: 0.75rem;
            padding: 0.4rem 0.45rem;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .user-card:hover,
        .user-card.is-active {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background-color: #1e293b;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .user-name {
            font-size: 0.82rem;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.25;
        }

        .user-role {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: capitalize;
        }

        .logout-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.55rem 0.85rem;
            border-radius: 8px;
            border: 1px solid rgba(239, 68, 68, 0.35);
            background-color: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .logout-btn:hover {
            background-color: var(--accent-red);
            color: #ffffff;
        }

        /* Main Area */
        .main-wrapper {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 64px;
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-subtle);
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-width: 0;
        }

        .menu-toggle {
            display: none;
            background: transparent;
            border: 1px solid var(--border-subtle);
            color: #ffffff;
            border-radius: 8px;
            width: 36px;
            height: 36px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .topbar-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .notif-btn {
            position: relative;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            color: #cbd5e1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .notif-btn:hover {
            background-color: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }

        .notif-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            min-width: 16px;
            height: 16px;
            padding: 0 4px;
            border-radius: 999px;
            background-color: var(--accent-red);
            color: #ffffff;
            font-size: 0.62rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .topbar-avatar {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            background-color: var(--accent-red);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .topbar-avatar:hover {
            background-color: var(--accent-red-hover);
            transform: scale(1.04);
        }

        .page-content {
            padding: 1.5rem;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 35;
        }

        @media (max-width: 960px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                transform: translateX(-100%);
            }

            .sidebar.is-open {
                transform: translateX(0);
            }

            .sidebar-backdrop.is-open {
                display: block;
            }

            .menu-toggle {
                display: inline-flex;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div id="sidebarBackdrop" class="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <aside id="sidebar" class="sidebar" aria-label="Navigasi Utama">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <img
                src="{{ asset('images/tvs-logo.png') }}"
                alt="TVS Logo"
                class="brand-logo-img"
            >
            <div class="brand-text-wrap">
                <div class="brand-text-title">SPAREPART <span class="accent">SYSTEM</span></div>
                <div class="brand-text-sub">Warehouse Management</div>
            </div>
        </a>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Overview</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                <span class="nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1" />
                        <rect x="14" y="3" width="7" height="7" rx="1" />
                        <rect x="14" y="14" width="7" height="7" rx="1" />
                        <rect x="3" y="14" width="7" height="7" rx="1" />
                    </svg>
                    <span>Dashboard</span>
                </span>
            </a>

            <div class="nav-section-label">Inventory</div>
            <a href="{{ route('sparepart.index') }}" class="nav-link {{ request()->routeIs('sparepart.*') ? 'is-active' : '' }}">
                <span class="nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                    <span>Data Sparepart</span>
                </span>
            </a>

            <div class="nav-section-label">Permintaan</div>
            <span class="nav-link is-disabled" aria-disabled="true">
                <span class="nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                        <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                    </svg>
                    <span>Barang Masuk</span>
                </span>
                <span class="nav-badge-soon">Soon</span>
            </span>

            <a href="{{ route('outgoing.index') }}" class="nav-link {{ request()->routeIs('outgoing.*') ? 'is-active' : '' }}">
                <span class="nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                    <span>Barang Keluar</span>
                </span>
            </a>
        </nav>

        <div class="sidebar-footer">
            @auth
                <a href="{{ route('admin.home') }}" class="user-card {{ request()->routeIs('admin.home') ? 'is-active' : '' }}" title="Buka Home Admin">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">{{ auth()->user()->role ?? 'Administrator' }}</div>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            @endauth
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Buka menu navigasi">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="12" x2="21" y2="12" />
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <line x1="3" y1="18" x2="21" y2="18" />
                    </svg>
                </button>
                <div class="topbar-title">@yield('page-title', 'Dashboard Operasional')</div>
            </div>

            <div class="topbar-right">
                @php
                    $notificationCount = (int) (($metrics['lowStockCount'] ?? 0) + ($metrics['pendingRequestsCount'] ?? 0));
                @endphp
                <button type="button" class="notif-btn" title="Notifikasi" aria-label="Notifikasi">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                    </svg>
                    @if ($notificationCount > 0)
                        <span class="notif-badge">{{ $notificationCount > 99 ? '99+' : $notificationCount }}</span>
                    @endif
                </button>
                @auth
                    <a href="{{ route('admin.home') }}" class="topbar-avatar" title="Home Admin — {{ auth()->user()->name }}">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </a>
                @endauth
            </div>
        </header>

        <main class="page-content">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('is-open');
            document.getElementById('sidebarBackdrop').classList.toggle('is-open');
        }
    </script>
    @stack('scripts')
</body>
</html>
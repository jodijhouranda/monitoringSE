<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Monitoring SE2026')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            /* MODERN COLOR PALETTE */
            --c-primary: #4f46e5;      /* Indigo 600 */
            --c-primary-hover: #4338ca;/* Indigo 700 */
            --c-primary-light: #e0e7ff;/* Indigo 100 */
            --c-secondary: #0ea5e9;    /* Sky 500 */
            
            --c-success: #10b981;      /* Emerald 500 */
            --c-success-light: #d1fae5;
            --c-warning: #f59e0b;      /* Amber 500 */
            --c-warning-light: #fef3c7;
            --c-danger: #ef4444;       /* Red 500 */
            --c-danger-light: #fee2e2;
            
            --c-surface: #ffffff;
            --c-background: #f8fafc;   /* Slate 50 */
            --c-border: #e2e8f0;       /* Slate 200 */
            --c-border-hover: #cbd5e1; /* Slate 300 */
            
            --c-text-main: #0f172a;    /* Slate 900 */
            --c-text-muted: #64748b;   /* Slate 500 */
            --c-text-light: #94a3b8;   /* Slate 400 */
            
            --sidebar-width: 260px;
            --topbar-height: 72px;
            
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.03);
            
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--c-background);
            color: var(--c-text-main);
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* ── LAYOUT STRUCTURE ── */
        .app-layout {
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--c-surface);
            border-right: 1px solid var(--c-border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 50;
            transition: var(--transition);
        }

        .sidebar-header {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            border-bottom: 1px solid var(--c-border);
        }

        .logo-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-badge {
            background: linear-gradient(135deg, var(--c-primary), var(--c-secondary));
            color: white;
            font-size: 11px;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 6px;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
        }

        .logo-text {
            font-weight: 700;
            font-size: 18px;
            color: var(--c-text-main);
            letter-spacing: -0.3px;
        }

        .btn-close-sidebar {
            display: none;
            background: none;
            border: none;
            font-size: 18px;
            color: var(--c-text-muted);
            cursor: pointer;
        }

        .sidebar-menu {
            flex: 1;
            padding: 24px 16px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--c-text-light);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 16px 0 8px 12px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            color: var(--c-text-muted);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            transition: var(--transition);
        }

        .menu-item svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
            opacity: 0.8;
            transition: var(--transition);
        }

        .menu-item:hover {
            background: var(--c-background);
            color: var(--c-text-main);
        }
        
        .menu-item:hover svg {
            opacity: 1;
        }

        .menu-item.active {
            background: var(--c-primary-light);
            color: var(--c-primary);
            font-weight: 600;
        }
        
        .menu-item.active svg {
            opacity: 1;
        }

        /* ── MAIN CONTENT ── */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-width: 0;
            transition: var(--transition);
        }

        /* ── TOPBAR ── */
        .topbar {
            height: var(--topbar-height);
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--c-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-toggle-sidebar {
            display: none;
            background: white;
            border: 1px solid var(--c-border);
            width: 36px;
            height: 36px;
            border-radius: 8px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--c-text-main);
            box-shadow: var(--shadow-sm);
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--c-text-muted);
        }

        .breadcrumb a {
            color: var(--c-text-muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .breadcrumb a:hover {
            color: var(--c-primary);
        }

        .breadcrumb .sep {
            color: var(--c-border-hover);
        }

        .breadcrumb .current {
            color: var(--c-text-main);
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--c-primary-light), #c7d2fe);
            color: var(--c-primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.15);
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--c-text-main);
            line-height: 1.2;
        }

        .user-role {
            font-size: 12px;
            color: var(--c-text-muted);
            line-height: 1.2;
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: white;
            border: 1px solid var(--c-border);
            border-radius: 8px;
            color: var(--c-text-muted);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .btn-logout svg {
            width: 16px; height: 16px;
        }

        .btn-logout:hover {
            background: var(--c-danger-light);
            color: var(--c-danger);
            border-color: var(--c-danger-light);
        }

        /* ── CONTENT WRAPPER ── */
        .content-wrapper {
            padding: 32px;
            flex: 1;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        /* ── ALERTS ── */
        .alert {
            padding: 16px 20px;
            border-radius: var(--radius-md);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: var(--shadow-sm);
            border-left: 4px solid transparent;
        }
        
        .alert-success { 
            background: var(--c-success-light); 
            color: #065f46; 
            border-left-color: var(--c-success); 
        }
        .alert-error { 
            background: var(--c-danger-light); 
            color: #991b1b; 
            border-left-color: var(--c-danger); 
        }
        .alert-warning { 
            background: var(--c-warning-light); 
            color: #92400e; 
            border-left-color: var(--c-warning); 
        }

        /* ── GLOBAL COMPONENTS (Cards, Tables, Forms) ── */
        .card {
            background: var(--c-surface);
            border: 1px solid var(--c-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-bottom: 24px;
            transition: var(--transition);
        }
        
        .card:hover {
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--c-border);
            background: rgba(248, 250, 252, 0.5);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header h2 {
            font-size: 16px;
            font-weight: 600;
            color: var(--c-text-main);
        }

        .card-body {
            padding: 24px;
        }

        /* Tables */
        .tabel-wrap { 
            width: 100%;
            overflow-x: auto; 
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
        }
        
        thead th {
            background: var(--c-background);
            padding: 14px 16px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            color: var(--c-text-muted);
            border-bottom: 2px solid var(--c-border);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        
        tbody td {
            padding: 16px;
            border-bottom: 1px solid var(--c-border);
            vertical-align: middle;
            font-size: 14px;
            color: var(--c-text-main);
        }
        
        tbody tr:hover td { 
            background: var(--c-background); 
        }

        /* Forms */
        .form-group { margin-bottom: 20px; }
        .form-label { 
            display: block; 
            font-size: 13px; 
            font-weight: 600; 
            color: var(--c-text-main); 
            margin-bottom: 8px; 
        }
        .form-label .req { color: var(--c-danger); }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--c-border);
            border-radius: var(--radius-md);
            font-size: 14px;
            font-family: inherit;
            color: var(--c-text-main);
            background: white;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }
        .form-control:focus { 
            border-color: var(--c-primary); 
            outline: none;
            box-shadow: 0 0 0 4px var(--c-primary-light); 
        }
        select.form-control { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 100px; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }
        
        .btn-primary { 
            background: var(--c-primary); 
            color: white; 
        }
        
        .btn-primary:hover { 
            background: var(--c-primary-hover); 
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        /* Utilities */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            gap: 6px;
        }
        .badge-sudah   { background: var(--c-success-light); color: #065f46; }
        .badge-belum   { background: var(--c-danger-light); color: #991b1b; }
        .badge-proses  { background: var(--c-warning-light); color: #92400e; }

        /* Tabs */
        .nav-tabs { 
            display: flex; 
            gap: 8px; 
            border-bottom: 2px solid var(--c-border); 
            margin-bottom: 24px; 
            overflow-x: auto;
            scrollbar-width: none;
        }
        .nav-tabs::-webkit-scrollbar { display: none; }
        
        .nav-tab {
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            color: var(--c-text-muted);
            text-decoration: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            border-radius: 8px 8px 0 0;
            transition: var(--transition);
            display: inline-block;
        }
        .nav-tab:hover { 
            color: var(--c-primary); 
            background: rgba(79, 70, 229, 0.05); 
        }
        .nav-tab.aktif { 
            color: var(--c-primary); 
            border-bottom-color: var(--c-primary); 
        }

        .page-header { margin-bottom: 28px; }
        .page-header h1 { font-size: 24px; font-weight: 700; color: var(--c-text-main); letter-spacing: -0.5px; }
        .page-header p { color: var(--c-text-muted); margin-top: 6px; font-size: 14px; }


        /* ── MOBILE RESPONSIVE ── */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: var(--shadow-lg); }
            .main-content { margin-left: 0; }
            .btn-toggle-sidebar { display: flex; }
            .btn-close-sidebar { display: block; }
        }

        @media (max-width: 640px) {
            .topbar { padding: 0 16px; }
            .content-wrapper { padding: 20px 16px; }
            .user-info { display: none; }
            .btn-logout span { display: none; }
            .btn-logout { padding: 8px; }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="app-layout">
    
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('home') }}" class="logo-wrap">
                <span class="logo-badge">SE2026</span>
                <span class="logo-text">Monitoring</span>
            </a>
            <button class="btn-close-sidebar" id="closeSidebar">✕</button>
        </div>
        
        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                Dashboard
            </a>
            
            <div class="menu-label">MODUL PENGAWASAN</div>
            
            <a href="{{ route('pml.index') }}" class="menu-item {{ request()->routeIs('pml.*') || request()->routeIs('pcl.*') || request()->routeIs('karken.monitoring*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                Karken Monitoring
            </a>
            <a href="{{ route('karken.pengawasan') }}" class="menu-item {{ request()->routeIs('karken.pengawasan*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Karken Pengawasan
            </a>
            <a href="{{ route('karken.pemeriksaan') }}" class="menu-item {{ request()->routeIs('karken.pemeriksaan*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                Karken Pemeriksaan
            </a>

            @if(Auth::check() && Auth::user()->is_super_admin)
            <div class="menu-label">PENGATURAN DATA (ADMIN)</div>
            
            <a href="{{ route('wilayah-kerja.index') }}" class="menu-item {{ request()->routeIs('wilayah-kerja.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                Wilayah Kerja PCL
            </a>
            <a href="{{ route('import.create') }}" class="menu-item {{ request()->routeIs('import.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Import Data
            </a>
            @endif
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        
        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn-toggle-sidebar" id="toggleSidebar">
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                </button>
                @hasSection('breadcrumb')
                    <div class="breadcrumb">
                        @yield('breadcrumb')
                    </div>
                @endif
            </div>
            
            <div class="topbar-right">
                @if(Auth::check())
                    <div class="user-profile">
                        @if(Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" class="user-avatar" style="border: none; padding: 0; background: none; object-fit: cover;" title="{{ Auth::user()->nama }}" alt="Avatar">
                        @else
                            <div class="user-avatar" title="{{ Auth::user()->nama }}">
                                {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                            </div>
                        @endif
                        <div class="user-info">
                            <span class="user-name">{{ Auth::user()->nama }}</span>
                            <span class="user-role">Pengawas / PJ Kuda</span>
                        </div>
                    </div>

                    <a href="{{ route('pj-kuda.keluar') }}" class="btn-logout" title="Keluar">
                        <svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        <span>Keluar</span>
                    </a>
                @endif
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <div class="content-wrapper">
            {{-- ALERT FLASH --}}
            @if(session('sukses'))
                <div class="alert alert-success">
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    {{ session('sukses') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                    {{ session('error') }}
                </div>
            @endif
            @if(session('peringatan'))
                <div class="alert alert-warning">
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    {{ session('peringatan') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Overlay for mobile sidebar -->
    <div id="sidebarOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:45; backdrop-filter:blur(4px);"></div>
</div>

<script>
    // Sidebar toggle logic for mobile
    const toggleBtn = document.getElementById('toggleSidebar');
    const closeBtn = document.getElementById('closeSidebar');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function toggleMenu() {
        const isShowing = sidebar.classList.toggle('show');
        overlay.style.display = isShowing ? 'block' : 'none';
    }

    if (toggleBtn) toggleBtn.addEventListener('click', toggleMenu);
    if (closeBtn) closeBtn.addEventListener('click', toggleMenu);
    if (overlay) overlay.addEventListener('click', toggleMenu);
</script>

@stack('scripts')
</body>
</html>
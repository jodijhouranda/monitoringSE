<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Monitoring SE2026')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --biru:       #1a56db;
            --biru-muda:  #e8f0fe;
            --biru-tua:   #1e3a8a;
            --hijau:      #16a34a;
            --hijau-muda: #dcfce7;
            --kuning:     #ca8a04;
            --kuning-muda:#fef9c3;
            --merah:      #dc2626;
            --merah-muda: #fee2e2;
            --abu:        #6b7280;
            --abu-muda:   #f3f4f6;
            --abu-gelap:  #374151;
            --putih:      #ffffff;
            --border:     #e5e7eb;
            --teks:       #111827;
            --teks-abu:   #6b7280;
            --shadow:     0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.06);
            --shadow-md:  0 4px 6px rgba(0,0,0,.07), 0 2px 4px rgba(0,0,0,.06);
            --r:          10px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: var(--teks);
            min-height: 100vh;
            font-size: 14px;
            line-height: 1.6;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: var(--putih);
            border-bottom: 1px solid var(--border);
            padding: 0 24px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 16px;
            color: var(--biru-tua);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }
        .navbar-brand .logo-badge {
            background: var(--biru);
            color: white;
            font-size: 11px;
            font-family: 'DM Mono', monospace;
            font-weight: 500;
            padding: 3px 8px;
            border-radius: 5px;
            letter-spacing: .5px;
        }
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            overflow: hidden; /* Mencegah overflow komponen kanan */
        }
        .pj-badge {
            background: var(--biru-muda);
            color: var(--biru-tua);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
            max-width: 180px; /* Batasi lebar teks nama di desktop */
        }
        .btn-ganti {
            background: none;
            border: 1px solid var(--border);
            color: var(--abu-gelap);
            padding: 6px 14px;
            border-radius: 7px;
            font-size: 13px;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all .15s;
            flex-shrink: 0;
        }
        .btn-ganti:hover { background: var(--abu-muda); }

        /* ── BREADCRUMB ── */
        .breadcrumb-bar {
            background: var(--putih);
            border-bottom: 1px solid var(--border);
            padding: 10px 24px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--abu);
        }
        .breadcrumb-bar a { color: var(--biru); text-decoration: none; }
        .breadcrumb-bar a:hover { text-decoration: underline; }
        .breadcrumb-bar .sep { color: var(--border); }

        /* ── MAIN CONTENT ── */
        .main-wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 28px 24px;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            margin-bottom: 24px;
        }
        .page-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--teks);
        }
        .page-header p {
            color: var(--teks-abu);
            margin-top: 4px;
            font-size: 13px;
        }

        /* ── CARD ── */
        .card {
            background: var(--putih);
            border: 1px solid var(--border);
            border-radius: var(--r);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--abu-muda);
        }
        .card-header h2 { font-size: 15px; font-weight: 600; }
        .card-body { padding: 20px; }

        /* ── STAT CARDS ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: var(--putih);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 18px 20px;
            box-shadow: var(--shadow);
        }
        .stat-card .label { font-size: 12px; color: var(--abu); font-weight: 500; text-transform: uppercase; letter-spacing: .5px; }
        .stat-card .value { font-size: 28px; font-weight: 700; color: var(--teks); margin-top: 4px; font-family: 'DM Mono', monospace; }
        .stat-card .sub   { font-size: 12px; color: var(--abu); margin-top: 4px; }

        /* ── TOMBOL ── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .15s;
        }
        .btn-primary   { background: var(--biru); color: white; }
        .btn-primary:hover { background: var(--biru-tua); }
        .btn-success   { background: var(--hijau); color: white; }
        .btn-success:hover { opacity: .9; }
        .btn-outline   { background: white; border: 1px solid var(--border); color: var(--abu-gelap); }
        .btn-outline:hover { background: var(--abu-muda); }
        .btn-sm        { padding: 5px 12px; font-size: 12px; }

        /* ── TABEL RESPONSIVE ── */
        .tabel-wrap { 
            width: 100%;
            overflow-x: auto; 
            -webkit-overflow-scrolling: touch; /* Scroll halus di iOS */
        }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead th {
            background: var(--abu-muda);
            padding: 10px 14px;
            text-align: left;
            font-weight: 600;
            color: var(--abu-gelap);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fafafa; }

        /* ── BADGE STATUS ── */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            gap: 5px;
        }
        .badge-sudah   { background: var(--hijau-muda); color: var(--hijau); }
        .badge-belum   { background: var(--merah-muda); color: var(--merah); }
        .badge-proses  { background: var(--kuning-muda); color: var(--kuning); }

        /* ── PROGRESS BAR ── */
        .progress-wrap { background: var(--border); border-radius: 99px; height: 8px; overflow: hidden; }
        .progress-bar  { height: 100%; border-radius: 99px; background: var(--biru); transition: width .4s ease; }
        .progress-bar.hijau { background: var(--hijau); }

        /* ── FORM ── */
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--abu-gelap); margin-bottom: 6px; }
        .form-label .req { color: var(--merah); margin-left: 2px; }
        .form-control {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 13px;
            font-family: inherit;
            color: var(--teks);
            background: white;
            outline: none;
            transition: border-color .15s;
        }
        .form-control:focus { border-color: var(--biru); box-shadow: 0 0 0 3px rgba(26,86,219,.1); }
        select.form-control { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 90px; }

        /* ── ALERT ── */
        .alert { padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: var(--hijau-muda); color: var(--hijau); border: 1px solid #86efac; }
        .alert-error   { background: var(--merah-muda); color: var(--merah); border: 1px solid #fca5a5; }
        .alert-warning { background: var(--kuning-muda); color: var(--kuning); border: 1px solid #fde68a; }

        /* ── GRID LAYOUT ── */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }

        /* ── NAV TABS RESPONSIVE ── */
        .nav-tabs { 
            display: flex; 
            gap: 4px; 
            border-bottom: 2px solid var(--border); 
            margin-bottom: 24px; 
            overflow-x: auto;             /* Mengizinkan scroll horizontal pada HP */
            white-space: nowrap;          /* Tombol tab tidak pecah baris ke bawah */
            -webkit-overflow-scrolling: touch; 
            scrollbar-width: none;        /* Sembunyikan scrollbar di Firefox */
        }
        .nav-tabs::-webkit-scrollbar { display: none; /* Sembunyikan scrollbar di Chrome/Safari */ }
        
        .nav-tab {
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
            color: var(--abu);
            text-decoration: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            border-radius: 6px 6px 0 0;
            transition: all .15s;
            display: inline-block;
        }
        .nav-tab:hover { color: var(--biru); background: var(--biru-muda); }
        .nav-tab.aktif { color: var(--biru); border-bottom-color: var(--biru); }

        .check-group { display: flex; align-items: center; gap: 8px; }
        .check-group input[type=checkbox] { width: 16px; height: 16px; accent-color: var(--biru); cursor: pointer; }

        /* ═══ QUERIES MEDIA RESPONSIF (STANDAR MOBILE GLOBAL) ════ */
        @media (max-width: 768px) {
            .navbar { padding: 0 16px; }
            .navbar-brand h1, .navbar-brand { font-size: 14px; }
            .navbar-brand .logo-badge { font-size: 10px; padding: 2px 6px; }
            
            .pj-badge { 
                max-width: 110px; /* Memperkecil penampung nama agar tidak merusak navbar HP */
                font-size: 12px; 
                padding: 5px 10px; 
            }
            .btn-ganti { padding: 5px 10px; font-size: 12px; }

            .breadcrumb-bar { padding: 10px 16px; }
            .main-wrap { padding: 16px 16px 32px 16px; }

            .page-header h1 { font-size: 18px; }
            .card-header { padding: 12px 16px; flex-direction: row; }
            .card-body { padding: 16px; }

            .grid-2, .grid-3 { grid-template-columns: 1fr; gap: 12px; }
            .stat-grid { grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px; }
            .stat-card { padding: 14px 16px; }
            .stat-card .value { font-size: 22px; }
        }

        @media (max-width: 480px) {
            /* Sembunyikan text 'Sistem Monitoring' di HP super kecil, sisakan logo */
            .navbar-brand { font-size: 0; } 
            .navbar-brand .logo-badge { font-size: 12px; padding: 4px 8px; }
            .pj-badge { max-width: 90px; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <a href="{{ route('dashboard') }}" class="navbar-brand">
        <span class="logo-badge">SE2026</span>
        Sistem Monitoring
    </a>
    <div class="navbar-right">
        @if(session('pj_kuda_nama'))
            <span class="pj-badge" title="{{ session('pj_kuda_nama') }}">👤 {{ session('pj_kuda_nama') }}</span>
            <a href="{{ route('pj-kuda.keluar') }}" class="btn-ganti">Beranda</a>
        @endif
    </div>
</nav>

{{-- BREADCRUMB --}}
@hasSection('breadcrumb')
<div class="breadcrumb-bar">
    @yield('breadcrumb')
</div>
@endif

{{-- KONTEN UTAMA --}}
<div class="main-wrap">

    {{-- ALERT FLASH --}}
    @if(session('sukses'))
        <div class="alert alert-success">✓ {{ session('sukses') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">✕ {{ session('error') }}</div>
    @endif
    @if(session('peringatan'))
        <div class="alert alert-warning">⚠ {{ session('peringatan') }}</div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>
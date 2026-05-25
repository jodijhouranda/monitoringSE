@extends('layouts.app')

@section('title', 'Dashboard — ' . $pjKuda->nama)

@section('breadcrumb')
<a href="{{ route('home') }}" class="hover-link">Beranda</a>
<span class="sep">/</span>
<span class="current">Dashboard</span>
@endsection

@section('content')
<div class="dashboard-wrapper">
    {{-- HEADER --}}
    <div class="dashboard-header">
        <div class="header-text">
            <h1>Dashboard Pengawasan</h1>
            <p>Halo, <strong>{{ $pjKuda->nama }}</strong>! 👋 Berikut ringkasan progress pendataan tim Anda.</p>
        </div>
        <div class="header-action">
            <a href="{{ route('import.create') }}" class="btn-modern btn-outline">
                📥 Import Excel
            </a>
        </div>
    </div>

    {{-- MENU NAVIGASI (BENTO GRID) --}}
    <div class="bento-grid menu-grid" style="margin-bottom: 28px;">
        <a href="{{ route('pml.index') }}" class="bento-card nav-card card-biru">
            <div class="nav-icon">📋</div>
            <div class="nav-content">
                <h3>Karken Monitoring</h3>
                <p>Pantau progress PCL per SLS</p>
            </div>
            <div class="nav-arrow">→</div>
        </a>
        <a href="{{ route('karken.pengawasan') }}" class="bento-card nav-card card-kuning">
            <div class="nav-icon">🔍</div>
            <div class="nav-content">
                <h3>Karken Pengawasan</h3>
                <p>Catat hasil pengawasan lapangan</p>
            </div>
            <div class="nav-arrow">→</div>
        </a>
        <a href="{{ route('karken.pemeriksaan') }}" class="bento-card nav-card card-hijau">
            <div class="nav-icon">✅</div>
            <div class="nav-content">
                <h3>Karken Pemeriksaan</h3>
                <p>Periksa kesesuaian data per PML</p>
            </div>
            <div class="nav-arrow">→</div>
        </a>
    </div>

    @php
    // Kalkulasi persentase SLS murni (Logika Data Tetap Aman)
    $globalPersen = $totalSls > 0 ? round(($totalSlsSelesai / $totalSls) * 100, 1) : 0;
    @endphp

    {{-- STAT CARDS (BENTO GRID) --}}
    <div class="bento-grid stat-grid" style="margin-bottom: 28px;">
        <div class="bento-card stat-item">
            <div class="stat-icon bg-abu">📍</div>
            <div class="stat-info">
                <div class="label">Total SLS Target</div>
                <div class="value">{{ $totalSls }}</div>
                <div class="sub">Satuan Lingkungan Setempat</div>
            </div>
        </div>
        <div class="bento-card stat-item">
            <div class="stat-icon bg-biru">🚀</div>
            <div class="stat-info">
                <div class="label">SLS Selesai Didata</div>
                <div class="value text-biru">{{ $totalSlsSelesai }}</div>
                <div class="sub">Berdasarkan status selesai</div>
            </div>
        </div>
        <div class="bento-card stat-item">
            <div class="stat-icon bg-ungu">📊</div>
            <div class="stat-info">
                <div class="label">Progress Total</div>
                <div class="value text-ungu">{{ $globalPersen }}%</div>
                <div class="sub">{{ $totalSlsSelesai }} dari {{ $totalSls }} SLS selesai</div>
            </div>
        </div>
        <div class="bento-card stat-item">
            <div class="stat-icon bg-hijau">✨</div>
            <div class="stat-info">
                <div class="label">SLS Diperiksa</div>
                <div class="value text-hijau">{{ $totalDiperiksa }}</div>
                <div class="sub">Telah diverifikasi PJ Kuda</div>
            </div>
        </div>
    </div>

    {{-- PROGRESS PER PML --}}
    <div class="bento-card progress-section">
        <div class="section-head">
            <div class="title-wrap">
                <h2>📈 Progress Pendataan Tim Saya</h2>
                <p>Pantau capaian persentase setiap PML di bawah pengawasan Anda.</p>
            </div>
            <div class="global-badge">
                <span>Total Progress</span>
                <strong>{{ $globalPersen }}%</strong>
            </div>
        </div>

        <div class="progress-body">
            {{-- Global Progress Bar --}}
            <div class="prog-bar-wrap global" style="margin-bottom: 32px;">
                <div class="prog-track">
                    <div class="prog-fill {{ $globalPersen >= 100 ? 'fill-hijau' : 'fill-biru' }}" 
                         style="width: {{ min($globalPersen, 100) }}%"></div>
                </div>
            </div>

            <div class="pml-list">
                @foreach($pjKuda->pmls as $pml)
                @php
                $pmlSlsCount = 0;
                $pmlSlsSelesai = 0;
                
                foreach ($pml->pcls as $pcl) {
                    $wilayahs = \App\Models\WilayahKerjaPcl::wilayahMilikPcl($pcl->id);
                    $pmlSlsCount += $wilayahs->count();
                    
                    $dsMap = \App\Models\DataSensus::where('pcl_id', $pcl->id)
                        ->whereIn('wilayah_id', $wilayahs->pluck('id'))
                        ->get()
                        ->keyBy('wilayah_id');

                    foreach ($wilayahs as $w) {
                        if ($dsMap->get($w->id)?->sls_selesai_didata === 'Sudah') {
                            $pmlSlsSelesai++;
                        }
                    }
                }
                $pmlPersen = $pmlSlsCount > 0 ? round(($pmlSlsSelesai / $pmlSlsCount) * 100, 1) : 0;
                @endphp
                
                <div class="pml-item">
                    <div class="pml-info">
                        <div class="pml-name">
                            <span class="avatar-mini">{{ strtoupper(substr($pml->nama, 0, 1)) }}</span>
                            <span style="font-weight:600;">{{ $pml->nama }}</span>
                        </div>
                        <div class="pml-stats">
                            <span class="sls-count">{{ $pmlSlsSelesai }}/{{ $pmlSlsCount }} SLS</span>
                            <span class="persen-badge {{ $pmlPersen >= 100 ? 'bg-hijau-light text-hijau' : 'bg-abu-light text-abu' }}">
                                {{ $pmlPersen }}%
                            </span>
                        </div>
                    </div>
                    <div class="prog-track mini">
                        <div class="prog-fill {{ $pmlPersen >= 100 ? 'fill-hijau' : 'fill-biru' }}" 
                             style="width: {{ min($pmlPersen, 100) }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@500;600&display=swap');

    /* SCOPED CSS KHUSUS DASHBOARD */
    .dashboard-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
        --c-biru: #4f46e5;
        --c-biru-light: #e0e7ff;
        --c-ungu: #7c3aed;
        --c-ungu-light: #ede9fe;
        --c-hijau: #10b981;
        --c-hijau-light: #d1fae5;
        --c-kuning: #f59e0b;
        --c-kuning-light: #fef3c7;
        --c-abu: #64748b;
        --c-abu-light: #f1f5f9;
        --c-teks: #0f172a;
        --c-bg-card: rgba(255, 255, 255, 0.95);
        --c-border: #e2e8f0;
        
        color: var(--c-teks);
        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 40px;
    }

    /* HEADER */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 32px;
        flex-wrap: wrap;
        gap: 16px;
    }
    .header-text h1 {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 6px;
        letter-spacing: -0.5px;
    }
    .header-text p {
        color: var(--c-abu);
        font-size: 15px;
        margin: 0;
    }
    
    /* BUTTON MODERN */
    .btn-modern {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .btn-outline {
        background: white;
        color: var(--c-teks);
        border: 2px solid var(--c-border);
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .btn-outline:hover {
        border-color: var(--c-biru);
        color: var(--c-biru);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.1);
        transform: translateY(-2px);
    }

    /* BENTO GRIDS & CARDS */
    .bento-grid {
        display: grid;
        gap: 20px;
    }
    .menu-grid { grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
    .stat-grid { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
    
    .bento-card {
        background: var(--c-bg-card);
        border: 1px solid var(--c-border);
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    /* NAV CARDS (MENU) */
    .nav-card {
        padding: 24px;
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: inherit;
        z-index: 1;
    }
    .nav-card::before {
        content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.5) 100%);
        z-index: -1; opacity: 0; transition: opacity 0.3s;
    }
    .nav-card:hover {
        transform: translateY(-4px);
        border-color: transparent;
    }
    .nav-card:hover::before { opacity: 1; }
    
    .card-biru:hover { box-shadow: 0 12px 24px -6px rgba(79, 70, 229, 0.2); border-color: var(--c-biru); }
    .card-kuning:hover { box-shadow: 0 12px 24px -6px rgba(245, 158, 11, 0.2); border-color: var(--c-kuning); }
    .card-hijau:hover { box-shadow: 0 12px 24px -6px rgba(16, 185, 129, 0.2); border-color: var(--c-hijau); }

    .nav-icon { font-size: 32px; margin-bottom: 16px; }
    .nav-content h3 { font-size: 16px; font-weight: 700; margin: 0 0 6px 0; }
    .nav-content p { font-size: 13px; color: var(--c-abu); margin: 0; line-height: 1.4; }
    .nav-arrow { position: absolute; bottom: 24px; right: 24px; font-size: 20px; font-weight: bold; opacity: 0; transform: translateX(-10px); transition: all 0.3s; }
    .nav-card:hover .nav-arrow { opacity: 1; transform: translateX(0); }
    
    .card-biru:hover .nav-arrow { color: var(--c-biru); }
    .card-kuning:hover .nav-arrow { color: var(--c-kuning); }
    .card-hijau:hover .nav-arrow { color: var(--c-hijau); }

    /* STAT CARDS */
    .stat-item {
        padding: 24px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }
    .stat-item:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.04); }
    .stat-icon {
        width: 48px; height: 48px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; flex-shrink: 0;
    }
    .stat-info .label { font-size: 13px; font-weight: 600; color: var(--c-abu); margin-bottom: 4px; }
    .stat-info .value { font-family: 'DM Mono', monospace; font-size: 28px; font-weight: 700; line-height: 1.1; margin-bottom: 6px; }
    .stat-info .sub { font-size: 12px; color: var(--c-abu); }

    /* PROGRESS PER PML */
    .progress-section { padding: 32px; }
    .section-head { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px; flex-wrap: wrap; gap: 16px; }
    .title-wrap h2 { font-size: 20px; font-weight: 700; margin: 0 0 6px 0; }
    .title-wrap p { font-size: 14px; color: var(--c-abu); margin: 0; }
    
    .global-badge { background: var(--c-biru-light); color: var(--c-biru); padding: 12px 20px; border-radius: 16px; text-align: right; }
    .global-badge span { display: block; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.8; }
    .global-badge strong { font-family: 'DM Mono', monospace; font-size: 24px; font-weight: 700; }

    /* PROGRESS BARS */
    .prog-track { background: var(--c-abu-light); border-radius: 99px; width: 100%; overflow: hidden; }
    .prog-track.mini { height: 8px; }
    .prog-bar-wrap.global .prog-track { height: 16px; }
    
    .prog-fill { height: 100%; border-radius: 99px; transition: width 1s cubic-bezier(0.4, 0, 0.2, 1); }
    .fill-biru { background: linear-gradient(90deg, var(--c-biru), #818cf8); }
    .fill-hijau { background: linear-gradient(90deg, var(--c-hijau), #34d399); }

    .pml-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px; }
    .pml-item { background: #fafafa; padding: 16px; border-radius: 14px; border: 1px solid var(--c-border); transition: border-color 0.2s; }
    .pml-item:hover { border-color: var(--c-biru-light); background: white; }
    
    .pml-info { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .pml-name { display: flex; align-items: center; gap: 10px; font-size: 14px; }
    .avatar-mini { width: 28px; height: 28px; background: var(--c-biru-light); color: var(--c-biru); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px; }
    
    .pml-stats { display: flex; align-items: center; gap: 12px; }
    .sls-count { font-size: 13px; color: var(--c-abu); font-family: 'DM Mono', monospace; }
    .persen-badge { font-family: 'DM Mono', monospace; font-size: 12px; font-weight: 700; padding: 4px 8px; border-radius: 6px; }

    /* UTILITIES */
    .bg-abu { background: var(--c-abu-light); color: var(--c-abu); }
    .bg-biru { background: var(--c-biru-light); color: var(--c-biru); }
    .bg-ungu { background: var(--c-ungu-light); color: var(--c-ungu); }
    .bg-hijau { background: var(--c-hijau-light); color: var(--c-hijau); }
    
    .bg-hijau-light { background: var(--c-hijau-light); }
    .bg-abu-light { background: var(--c-abu-light); }
    
    .text-biru { color: var(--c-biru); }
    .text-ungu { color: var(--c-ungu); }
    .text-hijau { color: var(--c-hijau); }
    .text-abu { color: var(--c-abu); }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .dashboard-header { flex-direction: column; align-items: flex-start; }
        .section-head { flex-direction: column; }
        .global-badge { width: 100%; text-align: left; display: flex; justify-content: space-between; align-items: center; }
        .pml-list { grid-template-columns: 1fr; }
        .progress-section { padding: 20px; }
    }
</style>
@endpush
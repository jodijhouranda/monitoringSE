@extends('layouts.app')

@section('title', 'Dashboard — ' . $pjKuda->nama)

@section('breadcrumb')
<a href="{{ route('home') }}">Beranda</a>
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
            <a href="{{ route('import.create') }}" class="btn-import">
                <svg viewBox="0 0 24 24" stroke="currentColor" fill="none"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Import Excel
            </a>
        </div>
    </div>

    {{-- MENU NAVIGASI (BENTO GRID) --}}
    <div class="bento-grid menu-grid">
        <a href="{{ route('pml.index') }}" class="bento-card nav-card card-indigo">
            <div class="nav-icon-wrap">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </div>
            <div class="nav-content">
                <h3>Karken Monitoring</h3>
                <p>Pantau progress PCL per SLS</p>
            </div>
            <div class="nav-arrow">→</div>
        </a>
        
        <a href="{{ route('karken.pengawasan') }}" class="bento-card nav-card card-amber">
            <div class="nav-icon-wrap">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>
            <div class="nav-content">
                <h3>Karken Pengawasan</h3>
                <p>Catat hasil pengawasan lapangan</p>
            </div>
            <div class="nav-arrow">→</div>
        </a>
        
        <a href="{{ route('karken.pemeriksaan') }}" class="bento-card nav-card card-emerald">
            <div class="nav-icon-wrap">
                <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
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
    <div class="bento-grid stat-grid">
        <div class="bento-card stat-item">
            <div class="stat-icon bg-slate-light text-slate">
                <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            </div>
            <div class="stat-info">
                <div class="label">Total SLS Target</div>
                <div class="value">{{ $totalSls }}</div>
                <div class="sub">Satuan Lingkungan Setempat</div>
            </div>
        </div>
        
        <div class="bento-card stat-item">
            <div class="stat-icon bg-indigo-light text-indigo">
                <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path></svg>
            </div>
            <div class="stat-info">
                <div class="label">SLS Selesai Didata</div>
                <div class="value text-indigo">{{ $totalSlsSelesai }}</div>
                <div class="sub">Berdasarkan status selesai</div>
            </div>
        </div>
        
        <div class="bento-card stat-item">
            <div class="stat-icon bg-violet-light text-violet">
                <svg viewBox="0 0 24 24"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
            </div>
            <div class="stat-info">
                <div class="label">Progress Total</div>
                <div class="value text-violet">{{ $globalPersen }}%</div>
                <div class="sub">{{ $totalSlsSelesai }} dari {{ $totalSls }} SLS selesai</div>
            </div>
        </div>
        
        <div class="bento-card stat-item">
            <div class="stat-icon bg-emerald-light text-emerald">
                <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            </div>
            <div class="stat-info">
                <div class="label">SLS Diperiksa</div>
                <div class="value text-emerald">{{ $totalDiperiksa }}</div>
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
            <div class="prog-bar-wrap global">
                <div class="prog-track">
                    <div class="prog-fill {{ $globalPersen >= 100 ? 'fill-emerald' : 'fill-indigo' }}" 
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
                            <span class="pml-title">{{ $pml->nama }}</span>
                        </div>
                        <div class="pml-stats">
                            <span class="sls-count">{{ $pmlSlsSelesai }}/{{ $pmlSlsCount }} SLS</span>
                            <span class="persen-badge {{ $pmlPersen >= 100 ? 'badge-emerald' : 'badge-slate' }}">
                                {{ $pmlPersen }}%
                            </span>
                        </div>
                    </div>
                    <div class="prog-track mini">
                        <div class="prog-fill {{ $pmlPersen >= 100 ? 'fill-emerald' : 'fill-indigo' }}" 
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
    /* ── DASHBOARD SCOPED CSS ── */
    .dashboard-wrapper {
        display: flex;
        flex-direction: column;
        gap: 32px;
    }

    /* HEADER */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .header-text h1 {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
        color: var(--c-text-main);
    }
    
    .header-text p {
        color: var(--c-text-muted);
        font-size: 15px;
        margin: 0;
    }
    
    .btn-import {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: var(--radius-lg);
        background: white;
        border: 1px solid var(--c-border);
        color: var(--c-text-main);
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        box-shadow: var(--shadow-sm);
    }
    
    .btn-import svg { width: 18px; height: 18px; stroke-width: 2; }
    
    .btn-import:hover {
        background: var(--c-primary-light);
        color: var(--c-primary);
        border-color: var(--c-primary-light);
        transform: translateY(-2px);
    }

    /* BENTO GRIDS */
    .bento-grid {
        display: grid;
        gap: 24px;
    }
    
    .menu-grid { grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); }
    .stat-grid { grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
    
    .bento-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-xl);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    /* NAV CARDS (MENU) */
    .nav-card {
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: inherit;
        z-index: 1;
        cursor: pointer;
    }
    
    .nav-card::before {
        content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.4) 100%);
        z-index: -1; opacity: 0; transition: opacity 0.3s;
    }
    
    .nav-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
    }
    
    .nav-card:hover::before { opacity: 1; }
    
    .card-indigo:hover { border-color: var(--c-primary); }
    .card-indigo .nav-icon-wrap { background: var(--c-primary-light); color: var(--c-primary); }
    
    .card-amber:hover { border-color: var(--c-warning); }
    .card-amber .nav-icon-wrap { background: var(--c-warning-light); color: var(--c-warning); }
    
    .card-emerald:hover { border-color: var(--c-success); }
    .card-emerald .nav-icon-wrap { background: var(--c-success-light); color: var(--c-success); }

    .nav-icon-wrap { 
        width: 48px; height: 48px; 
        border-radius: 14px; 
        display: flex; align-items: center; justify-content: center; 
        margin-bottom: 20px;
        transition: var(--transition);
    }
    
    .nav-icon-wrap svg { width: 24px; height: 24px; stroke: currentColor; stroke-width: 2; fill: none; }
    
    .nav-content h3 { font-size: 18px; font-weight: 700; margin: 0 0 8px 0; letter-spacing: -0.3px; }
    .nav-content p { font-size: 14px; color: var(--c-text-muted); margin: 0; line-height: 1.5; }
    
    .nav-arrow { 
        position: absolute; bottom: 32px; right: 28px; 
        font-size: 24px; font-weight: bold; 
        opacity: 0; transform: translateX(-10px); 
        transition: var(--transition); 
    }
    
    .nav-card:hover .nav-arrow { opacity: 1; transform: translateX(0); }
    .card-indigo:hover .nav-arrow { color: var(--c-primary); }
    .card-amber:hover .nav-arrow { color: var(--c-warning); }
    .card-emerald:hover .nav-arrow { color: var(--c-success); }

    /* STAT CARDS */
    .stat-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 24px;
    }
    
    .stat-item:hover { 
        transform: translateY(-4px); 
        box-shadow: var(--shadow-lg); 
    }
    
    .stat-icon {
        width: 54px; height: 54px; 
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    
    .stat-icon svg { width: 24px; height: 24px; stroke: currentColor; stroke-width: 2; fill: none; }
    
    .stat-info .label { 
        font-size: 13px; font-weight: 600; 
        color: var(--c-text-muted); 
        margin-bottom: 6px; 
    }
    
    .stat-info .value { 
        font-family: 'JetBrains Mono', monospace; 
        font-size: 32px; font-weight: 800; 
        line-height: 1.1; margin-bottom: 6px; 
        letter-spacing: -1px;
    }
    
    .stat-info .sub { font-size: 12px; color: var(--c-text-light); }

    /* UTILITIES STATS */
    .bg-slate-light { background: #f1f5f9; }
    .text-slate { color: #475569; }
    
    .bg-indigo-light { background: var(--c-primary-light); }
    .text-indigo { color: var(--c-primary); }
    
    .bg-violet-light { background: #ede9fe; }
    .text-violet { color: #7c3aed; }
    
    .bg-emerald-light { background: var(--c-success-light); }
    .text-emerald { color: var(--c-success); }

    /* PROGRESS PER PML */
    .progress-section { padding: 32px; }
    
    .section-head { 
        display: flex; justify-content: space-between; 
        align-items: flex-start; margin-bottom: 32px; 
        flex-wrap: wrap; gap: 20px; 
    }
    
    .title-wrap h2 { font-size: 22px; font-weight: 700; margin: 0 0 8px 0; }
    .title-wrap p { font-size: 14px; color: var(--c-text-muted); margin: 0; }
    
    .global-badge { 
        background: linear-gradient(135deg, var(--c-primary-light), white); 
        border: 1px solid var(--c-primary-light);
        padding: 16px 24px; 
        border-radius: var(--radius-lg); 
        text-align: right; 
        box-shadow: var(--shadow-sm);
    }
    
    .global-badge span { 
        display: block; font-size: 12px; font-weight: 700; 
        color: var(--c-primary); text-transform: uppercase; 
        letter-spacing: 1px; margin-bottom: 4px;
    }
    
    .global-badge strong { 
        font-family: 'JetBrains Mono', monospace; 
        font-size: 32px; font-weight: 800; color: var(--c-text-main);
    }

    /* PROGRESS BARS */
    .prog-bar-wrap { margin-bottom: 40px; }
    
    .prog-track { 
        background: var(--c-border); 
        border-radius: 99px; width: 100%; overflow: hidden; 
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .prog-track.mini { height: 8px; }
    .prog-bar-wrap.global .prog-track { height: 16px; }
    
    .prog-fill { 
        height: 100%; border-radius: 99px; 
        transition: width 1.2s cubic-bezier(0.34, 1.56, 0.64, 1); 
    }
    
    .fill-indigo { background: linear-gradient(90deg, #6366f1, #818cf8); }
    .fill-emerald { background: linear-gradient(90deg, #10b981, #34d399); }

    .pml-list { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); 
        gap: 24px; 
    }
    
    .pml-item { 
        background: white; 
        padding: 20px; 
        border-radius: var(--radius-lg); 
        border: 1px solid var(--c-border); 
        transition: var(--transition); 
    }
    
    .pml-item:hover { 
        border-color: var(--c-primary-light); 
        box-shadow: var(--shadow-md); 
        transform: translateY(-2px);
    }
    
    .pml-info { 
        display: flex; justify-content: space-between; 
        align-items: center; margin-bottom: 16px; 
    }
    
    .pml-name { display: flex; align-items: center; gap: 12px; }
    
    .avatar-mini { 
        width: 32px; height: 32px; 
        background: linear-gradient(135deg, var(--c-background), var(--c-border)); 
        color: var(--c-text-main); 
        border-radius: 10px; 
        display: flex; align-items: center; justify-content: center; 
        font-weight: 700; font-size: 13px; 
    }
    
    .pml-title { font-size: 15px; font-weight: 600; color: var(--c-text-main); }
    
    .pml-stats { display: flex; align-items: center; gap: 12px; }
    .sls-count { font-size: 13px; color: var(--c-text-muted); font-family: 'JetBrains Mono', monospace; font-weight: 500;}
    
    .persen-badge { 
        font-family: 'JetBrains Mono', monospace; 
        font-size: 12px; font-weight: 700; 
        padding: 4px 8px; border-radius: 6px; 
    }
    .badge-emerald { background: var(--c-success-light); color: var(--c-success); }
    .badge-slate { background: var(--c-background); color: var(--c-text-muted); }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .dashboard-header { flex-direction: column; align-items: flex-start; }
        .section-head { flex-direction: column; }
        .global-badge { width: 100%; text-align: left; display: flex; justify-content: space-between; align-items: center; }
        .pml-list { grid-template-columns: 1fr; }
        .progress-section { padding: 24px 20px; }
    }
</style>
@endpush
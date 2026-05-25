@extends('layouts.app')

@section('title', 'Pilih PML')

@section('breadcrumb')
<a href="{{ route('dashboard') }}" class="hover-link">Dashboard</a>
<span class="sep">/</span>
<span class="current">Pilih PML</span>
@endsection

@section('content')
<div class="pml-wrapper">
    {{-- HEADER --}}
    <div class="page-header">
        <div class="header-text">
            <h1>👥 Pilih Tim PML</h1>
            <p>Pilih nama Pengawas Mutu Lapangan (PML) yang ingin Anda pantau progressnya secara spesifik.</p>
        </div>
        <div class="header-action">
            <a href="{{ route('dashboard') }}" class="btn-outline-modern">
                <span class="icon">←</span> Kembali
            </a>
        </div>
    </div>

    {{-- KONDISI KOSONG --}}
    @if($pmls->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">📂</div>
        <h3>Belum Ada Data PML</h3>
        <p>Silakan kembali ke Dashboard dan lakukan <strong>Import Data Excel</strong> terlebih dahulu.</p>
    </div>
    @else
    
    {{-- BENTO GRID DAFTAR PML --}}
    <div class="pml-grid">
        @foreach($pmls as $pml)
        <a href="{{ route('pcl.index', $pml) }}" class="pml-card">
            <div class="card-content">
                <div class="pml-avatar">
                    {{ strtoupper(substr($pml->nama, 0, 1)) }}
                </div>
                <div class="pml-info">
                    <h3 class="pml-name">{{ $pml->nama }}</h3>
                    <div class="pml-stats">
                        <span class="stat-badge bg-biru-light text-biru">
                            <strong style="font-family: 'DM Mono', monospace;">{{ $pml->total_pcl }}</strong> PCL
                        </span>
                        <span class="stat-badge bg-abu-light text-abu">
                            <strong style="font-family: 'DM Mono', monospace;">{{ $pml->total_sls }}</strong> SLS
                        </span>
                    </div>
                </div>
                <div class="pml-arrow">→</div>
            </div>
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@500;600&display=swap');

    /* SCOPED CSS KHUSUS HALAMAN PML */
    .pml-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
        --c-biru: #4f46e5;
        --c-biru-light: #e0e7ff;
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
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 32px;
    }
    .header-text h1 {
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }
    .header-text p {
        color: var(--c-abu);
        font-size: 15px;
        margin: 0;
    }

    /* TOMBOL KEMBALI */
    .header-action {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    .btn-outline-modern {
        background: white;
        color: var(--c-teks);
        padding: 12px 24px;
        border: 1px solid var(--c-border);
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }
    .btn-outline-modern:hover {
        background: var(--c-abu-light);
        border-color: #cbd5e1;
    }

    /* BENTO GRID */
    .pml-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
    }

    /* PML CARDS */
    .pml-card {
        background: var(--c-bg-card);
        border: 1px solid var(--c-border);
        border-radius: 20px;
        padding: 20px;
        text-decoration: none;
        color: inherit;
        display: block;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 12px -4px rgba(0,0,0,0.02);
        position: relative;
        overflow: hidden;
    }
    
    .pml-card::before {
        content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0) 0%, rgba(79, 70, 229, 0.03) 100%);
        z-index: 0; opacity: 0; transition: opacity 0.3s;
    }

    .pml-card:hover {
        transform: translateY(-4px);
        border-color: var(--c-biru);
        box-shadow: 0 12px 24px -6px rgba(79, 70, 229, 0.15);
    }
    .pml-card:hover::before { opacity: 1; }

    .card-content {
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        z-index: 1;
    }

    .pml-avatar {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: var(--c-biru-light);
        color: var(--c-biru);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 20px;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }
    .pml-card:hover .pml-avatar {
        background: var(--c-biru);
        color: white;
        transform: scale(1.05) rotate(-5deg);
    }

    .pml-info { flex: 1; }
    .pml-name {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 8px 0;
        line-height: 1.2;
    }
    
    .pml-stats {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .stat-badge {
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .pml-arrow {
        font-size: 20px;
        font-weight: bold;
        color: var(--c-abu);
        opacity: 0;
        transform: translateX(-10px);
        transition: all 0.3s ease;
    }
    .pml-card:hover .pml-arrow {
        opacity: 1;
        color: var(--c-biru);
        transform: translateX(0);
    }

    /* EMPTY STATE */
    .empty-state {
        background: #f8fafc;
        border: 2px dashed var(--c-border);
        border-radius: 24px;
        padding: 60px 20px;
        text-align: center;
        color: var(--c-abu);
    }
    .empty-icon { font-size: 48px; margin-bottom: 16px; opacity: 0.5; }
    .empty-state h3 { font-size: 18px; font-weight: 700; color: var(--c-teks); margin-bottom: 8px; }
    .empty-state p { font-size: 14px; max-width: 400px; margin: 0 auto; line-height: 1.5; }

    /* UTILITIES */
    .bg-biru-light { background: var(--c-biru-light); }
    .bg-abu-light { background: var(--c-abu-light); }
    .text-biru { color: var(--c-biru); }
    .text-abu { color: var(--c-abu); }

    /* RESPONSIVE */
    @media (max-width: 640px) {
        .page-header { flex-direction: column; align-items: flex-start; }
        .header-action { width: 100%; }
        .btn-outline-modern { width: 100%; justify-content: center; }
        .pml-grid { grid-template-columns: 1fr; }
        .pml-avatar { width: 48px; height: 48px; font-size: 18px; }
        .pml-name { font-size: 15px; }
        .pml-arrow { display: none; /* Hilangkan panah di layar kecil agar tidak sesak */ }
        .pml-card { padding: 16px; }
    }
</style>
@endpush
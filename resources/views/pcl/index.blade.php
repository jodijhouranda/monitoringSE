@extends('layouts.app')

@section('title', 'Pilih PCL — ' . $pml->nama)

@section('breadcrumb')
<a href="{{ route('dashboard') }}" class="hover-link">Dashboard</a>
<span class="sep">/</span>
<a href="{{ route('pml.index') }}" class="hover-link">PML</a>
<span class="sep">/</span>
<span class="current">{{ $pml->nama }}</span>
@endsection

@section('content')
<div class="pcl-wrapper">
    {{-- HEADER --}}
    <div class="page-header">
        <div class="header-text">
            <span class="super-title">Tim PML</span>
            <h1>👤 {{ $pml->nama }}</h1>
            <p>Pilih Petugas Cacah Lapangan (PCL) di bawah naungan PML ini untuk melihat detail data dan melakukan monitoring.</p>
        </div>
        <div class="header-action">
            <a href="{{ route('pml.index') }}" class="btn-outline-modern">
                <span class="icon">←</span> Kembali
            </a>
        </div>
    </div>

    {{-- KONDISI KOSONG --}}
    @if($pcls->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">📭</div>
        <h3>Belum Ada Data PCL</h3>
        <p>Tidak ada data PCL yang ditemukan untuk PML ini.</p>
    </div>
    @else
    
    {{-- BENTO GRID DAFTAR PCL --}}
    <div class="pcl-grid">
        @foreach($pcls as $pcl)
        <a href="{{ route('pcl.show', [$pml, $pcl]) }}" class="pcl-card">
            
            {{-- Bagian Atas: Nama & Status Pemeriksaan --}}
            <div class="card-top">
                <div class="pcl-info">
                    <h3 class="pcl-name">{{ $pcl->nama }}</h3>
                    <div class="pcl-target">Target: <strong>{{ $pcl->sls_count }}</strong> SLS</div>
                </div>
                <div class="pcl-status">
                    @if($pcl->diperiksa === $pcl->sls_count && $pcl->sls_count > 0)
                        <span class="status-badge badge-hijau">✓ Selesai</span>
                    @elseif($pcl->diperiksa > 0)
                        <span class="status-badge badge-kuning">⏳ Proses</span>
                    @else
                        <span class="status-badge badge-abu">Belum</span>
                    @endif
                </div>
            </div>

            {{-- Bagian Tengah: Progress Bar Pendataan --}}
            <div class="card-middle">
                <div class="prog-header">
                    <span class="prog-label">Selesai Didata</span>
                    <span class="prog-percent {{ $pcl->persen >= 100 ? 'text-hijau' : 'text-biru' }}">{{ $pcl->persen }}%</span>
                </div>
                <div class="prog-track">
                    <div class="prog-fill {{ $pcl->persen >= 100 ? 'fill-hijau' : 'fill-biru' }}" 
                         style="width: {{ min($pcl->persen, 100) }}%"></div>
                </div>
                <div class="prog-detail">
                    <span>{{ $pcl->sls_selesai }} dari {{ $pcl->sls_count }} SLS</span>
                </div>
            </div>

            {{-- Bagian Bawah: Info Pemeriksaan PJ Kuda --}}
            <div class="card-bottom">
                <div class="bottom-label">Diperiksa PJ Kuda</div>
                <div class="bottom-value">
                    <strong>{{ $pcl->diperiksa }}</strong><span class="divider">/</span>{{ $pcl->sls_count }} SLS
                </div>
            </div>
            
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@500;600;700&display=swap');

    /* SCOPED CSS KHUSUS HALAMAN PCL */
    .pcl-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
        --c-biru: #4f46e5;
        --c-biru-light: #e0e7ff;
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
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 32px;
    }
    .super-title {
        display: inline-block;
        font-size: 13px;
        font-weight: 700;
        color: var(--c-biru);
        text-transform: uppercase;
        letter-spacing: 1px;
        background: var(--c-biru-light);
        padding: 4px 12px;
        border-radius: 8px;
        margin-bottom: 12px;
    }
    .header-text h1 { font-size: 26px; font-weight: 800; margin-bottom: 8px; letter-spacing: -0.5px; }
    .header-text p { color: var(--c-abu); font-size: 15px; margin: 0; }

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
    .pcl-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    /* PCL CARDS */
    .pcl-card {
        background: var(--c-bg-card);
        border: 1px solid var(--c-border);
        border-radius: 20px;
        padding: 24px;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 12px -4px rgba(0,0,0,0.02);
    }
    .pcl-card:hover {
        transform: translateY(-4px);
        border-color: var(--c-biru);
        box-shadow: 0 12px 24px -6px rgba(79, 70, 229, 0.15);
    }

    /* CARD TOP */
    .card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
        gap: 12px;
    }
    .pcl-name { font-size: 17px; font-weight: 700; margin: 0 0 4px 0; line-height: 1.3; }
    .pcl-target { font-size: 13px; color: var(--c-abu); }
    .pcl-target strong { font-family: 'DM Mono', monospace; color: var(--c-teks); }

    .status-badge {
        font-size: 12px;
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 8px;
        white-space: nowrap;
    }
    .badge-hijau { background: var(--c-hijau-light); color: #059669; }
    .badge-kuning { background: var(--c-kuning-light); color: #d97706; }
    .badge-abu { background: var(--c-abu-light); color: var(--c-abu); }

    /* CARD MIDDLE (PROGRESS) */
    .card-middle {
        margin-bottom: 20px;
    }
    .prog-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 8px;
    }
    .prog-label { font-size: 13px; font-weight: 600; color: var(--c-teks); }
    .prog-percent { font-family: 'DM Mono', monospace; font-size: 18px; font-weight: 700; line-height: 1; }
    
    .prog-track {
        background: var(--c-abu-light);
        border-radius: 99px;
        height: 10px;
        width: 100%;
        overflow: hidden;
        margin-bottom: 8px;
    }
    .prog-fill {
        height: 100%;
        border-radius: 99px;
        transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .fill-biru { background: linear-gradient(90deg, var(--c-biru), #818cf8); }
    .fill-hijau { background: linear-gradient(90deg, var(--c-hijau), #34d399); }

    .prog-detail { font-size: 12px; color: var(--c-abu); }

    /* CARD BOTTOM (PEMERIKSAAN) */
    .card-bottom {
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px dashed var(--c-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fafafa;
        margin: 0 -24px -24px -24px;
        padding: 16px 24px;
        border-radius: 0 0 20px 20px;
        transition: background 0.3s;
    }
    .pcl-card:hover .card-bottom { background: var(--c-biru-light); border-top-color: rgba(79, 70, 229, 0.2); }
    
    .bottom-label { font-size: 13px; color: var(--c-abu); font-weight: 500; }
    .pcl-card:hover .bottom-label { color: var(--c-biru); }
    
    .bottom-value { font-family: 'DM Mono', monospace; font-size: 13px; color: var(--c-abu); }
    .bottom-value strong { font-size: 15px; color: var(--c-teks); font-weight: 700; }
    .pcl-card:hover .bottom-value, .pcl-card:hover .bottom-value strong { color: var(--c-biru); }
    .divider { margin: 0 2px; color: var(--c-border); }
    .pcl-card:hover .divider { color: rgba(79, 70, 229, 0.3); }

    /* EMPTY STATE */
    .empty-state {
        background: #f8fafc;
        border: 2px dashed var(--c-border);
        border-radius: 24px;
        padding: 60px 20px;
        text-align: center;
        color: var(--c-abu);
    }
    .empty-icon { font-size: 48px; margin-bottom: 16px; opacity: 0.8; }
    .empty-state h3 { font-size: 18px; font-weight: 700; color: var(--c-teks); margin-bottom: 8px; }

    /* UTILITIES */
    .text-biru { color: var(--c-biru); }
    .text-hijau { color: var(--c-hijau); }

    /* RESPONSIVE */
    @media (max-width: 640px) {
        .page-header { flex-direction: column; align-items: flex-start; }
        .header-action { width: 100%; }
        .btn-outline-modern { width: 100%; justify-content: center; }
        .pcl-grid { grid-template-columns: 1fr; }
        .pcl-card { padding: 20px; }
        .card-bottom { margin: 0 -20px -20px -20px; padding: 16px 20px; }
    }
</style>
@endpush
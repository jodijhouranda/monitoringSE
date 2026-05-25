@extends('layouts.app')

@section('title', 'Detail PCL — ' . $pcl->nama)

@section('breadcrumb')
<a href="{{ route('dashboard') }}" class="hover-link">Dashboard</a>
<span class="sep">/</span>
<a href="{{ route('pml.index') }}" class="hover-link">PML</a>
<span class="sep">/</span>
<a href="{{ route('pcl.index', $pml) }}" class="hover-link">{{ $pml->nama }}</a>
<span class="sep">/</span>
<span class="current">{{ $pcl->nama }}</span>
@endsection

@section('content')
<div class="detail-wrapper">
    {{-- HEADER & TOMBOL AKSI --}}
    <div class="header-section">
        <div class="header-text">
            <span class="super-title">Petugas Cacah Lapangan</span>
            <h1>👤 {{ $pcl->nama }}</h1>
            <p>Di bawah pengawasan PML <strong>{{ $pml->nama }}</strong> &nbsp;&bull;&nbsp; Total <strong>{{ $wilayahs->count() }}</strong> Wilayah Tugas</p>
        </div>
        <div class="header-action">
            <a href="{{ route('pcl.index', $pml) }}" class="btn-outline-modern">
                <span class="icon">←</span> Kembali
            </a>
            <a href="{{ route('karken.monitoring', [$pml, $pcl]) }}" class="btn-primary-modern">
                <span class="icon">📋</span> Isi Karken Monitoring
            </a>
        </div>
    </div>

    {{-- TABEL DATA SLS (BENTO CARD) --}}
    <div class="bento-card">
        <div class="card-header-flex">
            <div class="title-wrap">
                <h2>📍 Wilayah Tugas (SLS)</h2>
                <span class="badge-count">{{ $wilayahs->count() }} Total</span>
            </div>
            
            {{-- FITUR PENCARIAN REALTIME --}}
            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" id="cariSls" class="search-input" placeholder="Cari nama SLS, desa, atau kode..." autocomplete="off">
            </div>
        </div>

        <div class="table-responsive">
            <table class="bento-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama SLS / Sub SLS</th>
                        <th width="20%">Wilayah (Desa/Kec/Kab)</th>
                        <th width="10%" style="text-align:center;">Target</th>
                        <th width="10%" style="text-align:center;">Selesai Didata</th>
                        <th width="10%" style="text-align:center;">Status SLS</th>
                        <th width="10%" style="text-align:center;">Luar BKU</th>
                        <th width="10%" style="text-align:center;">Diperiksa PJ</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($wilayahs as $i => $w)
                    {{-- MENGAMBIL DATA SENSUS AKTIF TANPA MENGUBAH LOGIKA ASLI --}}
                    @php $ds = $w->dataSensusAktif; @endphp
                    
                    <tr class="sls-row">
                        <td class="col-no">{{ $i + 1 }}</td>
                        <td>
                            <div class="sls-name">{{ $w->nmsls ?? $w->nmsubsls ?? '-' }}</div>
                            @if($w->kdsls)
                            <div class="sls-code">{{ $w->kdsls }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="wilayah-desa">{{ $w->nmdesa ?? '-' }}</div>
                            <div class="wilayah-kec">{{ $w->nmkec ?? '' }}{{ $w->nmkab ? ', '.$w->nmkab : '' }}</div>
                        </td>
                        <td class="col-num target-num">
                            {{ $w->jumlah_target }}
                        </td>
                        <td class="col-num">
                            {{ $ds?->jumlah_selesai ?? 0 }}
                        </td>
                        <td style="text-align:center;">
                            @if($ds?->sls_selesai_didata === 'Sudah')
                                <span class="status-badge badge-hijau">Sudah</span>
                            @else
                                <span class="status-badge badge-merah">Belum</span>
                            @endif
                        </td>
                        <td class="col-num">
                            {{ $ds?->jumlah_usaha_luar_bku ?? 0 }}
                        </td>
                        <td style="text-align:center;">
                            @if($ds?->sudah_diperiksa_pj_kuda === 'Sudah')
                                <span class="status-badge badge-hijau">Sudah</span>
                            @else
                                <span class="status-badge badge-merah">Belum</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="8" class="empty-state-table">
                            <div class="empty-icon">📂</div>
                            <div>Belum ada data SLS. Silakan import data Excel terlebih dahulu.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            {{-- Pesan jika pencarian tidak ditemukan --}}
            <div id="noMatchMessage" class="empty-state-table" style="display: none; border-top: 1px solid var(--c-border);">
                <div class="empty-icon">🤷‍♂️</div>
                <div>Tidak ada SLS yang cocok dengan pencarian Anda.</div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@500;600;700&display=swap');

    /* SCOPED CSS KHUSUS DETAIL PCL */
    .detail-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
        --c-biru: #4f46e5;
        --c-biru-hover: #4338ca;
        --c-biru-light: #e0e7ff;
        --c-hijau: #10b981;
        --c-hijau-light: #d1fae5;
        --c-merah: #ef4444;
        --c-merah-light: #fee2e2;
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

    /* HEADER & BUTTON */
    .header-section {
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
    .header-text h1 { font-size: 28px; font-weight: 800; margin-bottom: 8px; letter-spacing: -0.5px; }
    .header-text p { color: var(--c-abu); font-size: 15px; margin: 0; }

    .header-action {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-primary-modern {
        background: var(--c-biru);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }
    .btn-primary-modern:hover {
        background: var(--c-biru-hover);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.3);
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

    /* BENTO CARD & TABLE CONTROLS */
    .bento-card {
        background: var(--c-bg-card);
        border: 1px solid var(--c-border);
        border-radius: 20px;
        box-shadow: 0 4px 20px -4px rgba(0,0,0,0.03);
        overflow: hidden;
    }
    .card-header-flex {
        padding: 24px;
        border-bottom: 1px solid var(--c-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        background: #ffffff;
    }
    .title-wrap { display: flex; align-items: center; gap: 12px; }
    .title-wrap h2 { font-size: 18px; font-weight: 700; margin: 0; }
    .badge-count { background: var(--c-abu-light); color: var(--c-abu); font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 99px; }

    /* SEARCH INPUT */
    .search-wrap { position: relative; width: 100%; max-width: 350px; }
    .search-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--c-abu); font-size: 16px; }
    .search-input {
        width: 100%;
        padding: 12px 16px 12px 44px;
        border: 2px solid var(--c-border);
        border-radius: 12px;
        font-size: 14px;
        font-family: inherit;
        background: #f8fafc;
        outline: none;
        transition: all 0.2s ease;
    }
    .search-input:focus {
        background: white;
        border-color: var(--c-biru);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    /* TABLE STYLING */
    .table-responsive { overflow-x: auto; }
    .bento-table { width: 100%; border-collapse: collapse; min-width: 900px; }
    .bento-table th {
        background: #f8fafc;
        color: var(--c-abu);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px 20px;
        text-align: left;
        border-bottom: 2px solid var(--c-border);
        white-space: nowrap;
    }
    .bento-table td {
        padding: 16px 20px;
        border-bottom: 1px solid var(--c-border);
        vertical-align: middle;
        font-size: 14px;
    }
    .sls-row { transition: background 0.15s; }
    .sls-row:hover { background: #f8fafc; }
    .bento-table tr:last-child td { border-bottom: none; }

    /* TYPOGRAPHY IN TABLE */
    .col-no { color: var(--c-abu); font-family: 'DM Mono', monospace; font-size: 13px; }
    .col-num { text-align: center; font-family: 'DM Mono', monospace; font-size: 14px; font-weight: 500; }
    .target-num { font-weight: 700; color: var(--c-teks); }
    
    .sls-name { font-weight: 600; color: var(--c-teks); margin-bottom: 2px; }
    .sls-code { font-family: 'DM Mono', monospace; font-size: 11px; color: var(--c-abu); background: var(--c-abu-light); display: inline-block; padding: 2px 6px; border-radius: 4px; }
    
    .wilayah-desa { font-weight: 500; margin-bottom: 2px; }
    .wilayah-kec { font-size: 12px; color: var(--c-abu); }

    /* STATUS BADGES */
    .status-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
    }
    .badge-hijau { background: var(--c-hijau-light); color: #059669; }
    .badge-merah { background: var(--c-merah-light); color: #dc2626; }

    /* EMPTY STATE */
    .empty-state-table { padding: 48px 20px; text-align: center; color: var(--c-abu); }
    .empty-state-table .empty-icon { font-size: 32px; margin-bottom: 12px; opacity: 0.6; }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .card-header-flex { flex-direction: column; align-items: flex-start; }
        .search-wrap { max-width: 100%; }
        .header-section { flex-direction: column; align-items: flex-start; }
        .header-action { width: 100%; }
        .btn-outline-modern, .btn-primary-modern { width: 100%; justify-content: center; }
    }
</style>
@endpush

@push('scripts')
<script>
    // SCRIPT LIVE SEARCH (FILTER TABEL INSTAN)
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('cariSls');
        const rows = document.querySelectorAll('.sls-row');
        const noMatchMsg = document.getElementById('noMatchMessage');
        const emptyRow = document.getElementById('emptyRow');

        if(searchInput) {
            searchInput.addEventListener('keyup', function(e) {
                const term = e.target.value.toLowerCase().trim();
                let matchCount = 0;

                // Jika tabel aslinya sudah kosong, jangan jalankan script filter
                if(emptyRow) return;

                rows.forEach(row => {
                    // Ambil semua teks dalam baris tersebut
                    const text = row.textContent.toLowerCase();
                    
                    if (text.includes(term)) {
                        row.style.display = '';
                        matchCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Tampilkan pesan "Tidak Ditemukan" jika pencarian nihil
                if (matchCount === 0 && term !== "") {
                    noMatchMsg.style.display = 'block';
                } else {
                    noMatchMsg.style.display = 'none';
                }
            });
        }
    });
</script>
@endpush
@endsection
@extends('layouts.app')

@section('title', 'Karken Monitoring — ' . $pcl->nama)

@section('breadcrumb')
<a href="{{ route('dashboard') }}" class="hover-link">Dashboard</a>
<span class="sep">/</span>
<a href="{{ route('pml.index') }}" class="hover-link">PML</a>
<span class="sep">/</span>
<a href="{{ route('pcl.index', $pml) }}" class="hover-link">{{ $pml->nama }}</a>
<span class="sep">/</span>
<a href="{{ route('pcl.show', [$pml, $pcl]) }}" class="hover-link">{{ $pcl->nama }}</a>
<span class="sep">/</span>
<span class="current">Monitoring</span>
@endsection

@section('content')
<div class="monitoring-wrapper">
    
    {{-- HEADER & NAVIGASI ATAS --}}
    <div class="header-section">
        <div class="header-text">
            <span class="super-title">Formulir Monitoring</span>
            <h1>📋 Karken Monitoring</h1>
            <p>PCL: <strong>{{ $pcl->nama }}</strong> &nbsp;&bull;&nbsp; PML: <strong>{{ $pml->nama }}</strong></p>
        </div>
        <div class="header-action">
            <a href="{{ route('pcl.show', [$pml, $pcl]) }}" class="btn-modern btn-outline">
                <span class="icon">←</span> Kembali
            </a>
        </div>
    </div>

    {{-- FORM UTAMA --}}
    <form action="{{ route('karken.monitoring.update', [$pml, $pcl]) }}" method="POST" id="formMonitoring">
        @csrf
        @method('POST')

        <div class="bento-card">
            {{-- BAGIAN ATAS CARD: JUDUL, PENCARIAN & TOMBOL AKSI --}}
            <div class="card-header-flex">
                <div class="title-wrap">
                    <h2>Data Monitoring per SLS</h2>
                    <p class="subtitle">Perbarui progress pendataan dan status pemeriksaan.</p>
                </div>
                
                <div class="action-wrap">
                    {{-- FITUR PENCARIAN REALTIME --}}
                    <div class="search-wrap">
                        <span class="search-icon">🔍</span>
                        <input type="text" id="cariSls" class="search-input" placeholder="Cari SLS atau Wilayah..." autocomplete="off">
                    </div>

                    <div class="btn-group">
                        <button type="button" onclick="tandaiSemua()" class="btn-modern btn-kuning">
                            ✓ Tandai Semua Diperiksa
                        </button>
                        <button type="submit" class="btn-modern btn-primary">
                            💾 Simpan
                        </button>
                    </div>
                </div>
            </div>

            {{-- TABEL DATA --}}
            <div class="table-responsive">
                <table class="bento-table">
                    <thead>
                        <tr>
                            <th width="4%">No</th>
                            <th width="14%">Info Petugas</th>
                            <th width="20%">SLS / Wilayah</th>
                            <th width="8%" style="text-align:center;">Target</th>
                            <th width="12%" style="text-align:center;">Jml Selesai</th>
                            <th width="14%" style="text-align:center;">Status SLS</th>
                            <th width="14%" style="text-align:center;">Usaha Luar BKU</th>
                            <th width="14%" style="text-align:center;">Cek PJ Kuda</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse($wilayahs as $i => $w)
                        @php $ds = $w->dataSensusAktif; @endphp
                        <tr class="sls-row">
                            <td class="col-no">{{ $i + 1 }}</td>

                            {{-- Hidden wilayah_id --}}
                            <input type="hidden" name="data[{{ $i }}][wilayah_id]" value="{{ $w->id }}">

                            <td class="searchable-text">
                                <div class="info-pml">{{ $pml->nama }}</div>
                                <div class="info-pj">PJ: {{ session('pj_kuda_nama') }}</div>
                            </td>

                            <td class="searchable-text">
                                <div class="sls-name">{{ $w->nmsls ?? $w->nmsubsls ?? '-' }}</div>
                                @if($w->kdsls)
                                <div class="sls-code">{{ $w->kdsls }}</div>
                                @endif
                            </td>

                            <td class="col-num target-num">
                                {{ $w->jumlah_target }}
                            </td>

                            <td>
                                <input type="number"
                                    name="data[{{ $i }}][jumlah_selesai]"
                                    value="{{ $ds?->jumlah_selesai ?? 0 }}"
                                    min="0"
                                    class="modern-input center-text focus-biru">
                            </td>

                            <td>
                                <select name="data[{{ $i }}][sls_selesai_didata]" class="modern-select focus-biru">
                                    <option value="Belum" {{ ($ds?->sls_selesai_didata ?? 'Belum') === 'Belum' ? 'selected' : '' }}>Belum</option>
                                    <option value="Sudah" {{ ($ds?->sls_selesai_didata ?? '') === 'Sudah' ? 'selected' : '' }}>Sudah</option>
                                </select>
                            </td>

                            <td>
                                <input type="number"
                                    name="data[{{ $i }}][jumlah_usaha_luar_bku]"
                                    value="{{ $ds?->jumlah_usaha_luar_bku ?? 0 }}"
                                    min="0"
                                    class="modern-input center-text focus-kuning">
                            </td>

                            <td>
                                <select name="data[{{ $i }}][sudah_diperiksa_pj_kuda]" class="modern-select select-diperiksa focus-hijau">
                                    <option value="Belum" {{ ($ds?->sudah_diperiksa_pj_kuda ?? 'Belum') === 'Belum' ? 'selected' : '' }}>Belum</option>
                                    <option value="Sudah" {{ ($ds?->sudah_diperiksa_pj_kuda ?? '') === 'Sudah' ? 'selected' : '' }}>Sudah</option>
                                </select>
                            </td>
                        </tr>
                        @empty
                        <tr id="emptyRow">
                            <td colspan="8" class="empty-state-table">
                                <div class="empty-icon">📭</div>
                                <div>Belum ada data SLS untuk PCL ini.</div>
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

        {{-- NAVIGASI BAWAH --}}
        @if($wilayahs->isNotEmpty())
        <div class="bottom-action">
            <a href="{{ route('pcl.show', [$pml, $pcl]) }}" class="btn-modern btn-outline">← Kembali</a>
            <button type="submit" class="btn-modern btn-primary btn-large">💾 Simpan Perubahan</button>
        </div>
        @endif
    </form>
</div>

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@500;600;700&display=swap');

    /* SCOPED CSS KHUSUS HALAMAN MONITORING */
    .monitoring-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
        --c-biru: #4f46e5;
        --c-biru-hover: #4338ca;
        --c-biru-light: #e0e7ff;
        --c-hijau: #10b981;
        --c-kuning: #f59e0b;
        --c-kuning-hover: #d97706;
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
    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 24px;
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

    /* BENTO CARD */
    .bento-card {
        background: var(--c-bg-card);
        border: 1px solid var(--c-border);
        border-radius: 20px;
        box-shadow: 0 4px 20px -4px rgba(0,0,0,0.03);
        overflow: hidden;
        margin-bottom: 24px;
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
    .title-wrap h2 { font-size: 18px; font-weight: 700; margin: 0 0 4px 0; }
    .subtitle { font-size: 13px; color: var(--c-abu); margin: 0; }

    .action-wrap {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    /* SEARCH INPUT */
    .search-wrap { position: relative; width: 250px; }
    .search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--c-abu); font-size: 14px; }
    .search-input {
        width: 100%;
        padding: 10px 14px 10px 38px;
        border: 2px solid var(--c-border);
        border-radius: 10px;
        font-size: 13px;
        font-family: inherit;
        background: #f8fafc;
        outline: none;
        transition: all 0.2s ease;
    }
    .search-input:focus {
        background: white;
        border-color: var(--c-biru);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    /* BUTTONS */
    .btn-group { display: flex; gap: 8px; }
    .btn-modern {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        border: 1px solid transparent;
        font-family: inherit;
    }
    .btn-primary {
        background-color: var(--c-biru);
        color: white;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }
    .btn-primary:hover { background-color: var(--c-biru-hover); transform: translateY(-1px); }
    
    .btn-outline { background-color: white; border-color: var(--c-border); color: var(--c-teks); }
    .btn-outline:hover { background-color: var(--c-abu-light); border-color: #cbd5e1; }
    
    .btn-kuning { background-color: #fffbeb; border-color: #fde68a; color: #b45309; }
    .btn-kuning:hover { background-color: #fef3c7; border-color: #fcd34d; }

    .btn-large { padding: 12px 24px; font-size: 15px; }

    /* TABLE */
    .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .bento-table { width: 100%; border-collapse: collapse; min-width: 900px; }
    .bento-table th {
        background: #f8fafc; color: var(--c-abu); font-size: 12px; font-weight: 600;
        text-transform: uppercase; letter-spacing: 0.5px; padding: 14px 16px;
        text-align: left; border-bottom: 2px solid var(--c-border); white-space: nowrap;
    }
    .bento-table td { padding: 14px 16px; border-bottom: 1px solid var(--c-border); vertical-align: middle; }
    .sls-row:hover { background: #f8fafc; }
    .bento-table tr:last-child td { border-bottom: none; }

    /* TYPOGRAPHY TABLE */
    .col-no { color: var(--c-abu); font-family: 'DM Mono', monospace; font-size: 13px; }
    .info-pml { font-size: 13px; font-weight: 700; color: var(--c-teks); }
    .info-pj { font-size: 12px; color: var(--c-abu); margin-top: 2px; }
    .sls-name { font-weight: 600; color: var(--c-teks); }
    .sls-code { font-family: 'DM Mono', monospace; font-size: 11px; color: var(--c-abu); background: var(--c-abu-light); display: inline-block; padding: 2px 6px; border-radius: 4px; margin-top: 4px; }
    .col-num { text-align: center; font-family: 'DM Mono', monospace; font-size: 14px; }
    .target-num { font-weight: 700; font-size: 15px; color: var(--c-teks); }

    /* FORM INPUT MODERN */
    .modern-input, .modern-select {
        width: 100%;
        padding: 8px 12px;
        border: 2px solid var(--c-border);
        border-radius: 8px;
        background-color: #fff;
        font-size: 13px;
        font-family: inherit;
        color: var(--c-teks);
        transition: all 0.2s ease;
        box-sizing: border-box;
    }
    .center-text { text-align: center; font-family: 'DM Mono', monospace; font-weight: 600; }
    
    .focus-biru:focus { outline: none; border-color: var(--c-biru); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15); }
    .focus-kuning:focus { outline: none; border-color: var(--c-kuning); box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15); }
    .focus-hijau:focus { outline: none; border-color: var(--c-hijau); box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15); }

    /* MATIKAN ARROW BAWAAN INPUT NUMBER */
    .modern-input[type="number"]::-webkit-inner-spin-button,
    .modern-input[type="number"]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    .modern-input[type="number"] { -moz-appearance: textfield; }

    /* BOTTOM ACTION */
    .bottom-action { display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px; }

    /* EMPTY STATE */
    .empty-state-table { padding: 48px 20px; text-align: center; color: var(--c-abu); }
    .empty-state-table .empty-icon { font-size: 32px; margin-bottom: 12px; opacity: 0.6; }

    /* RESPONSIVE MOBILE */
    @media (max-width: 768px) {
        .card-header-flex { flex-direction: column; align-items: flex-start; }
        .action-wrap, .search-wrap { width: 100%; }
        .btn-group { width: 100%; flex-direction: column; }
        .btn-modern { width: 100%; }
        .header-section { flex-direction: column; align-items: flex-start; }
        .bottom-action { flex-direction: column-reverse; }
    }
</style>
@endpush

@push('scripts')
<script>
    // 1. FUNGSI TANDAI SEMUA DIPERIKSA
    function tandaiSemua() {
        document.querySelectorAll('.select-diperiksa').forEach(sel => {
            sel.value = 'Sudah';
            // Efek visual sukses
            sel.style.borderColor = 'var(--c-hijau)';
            sel.style.backgroundColor = 'var(--c-hijau-light)';
            sel.style.color = '#059669';
            
            setTimeout(() => {
                sel.style.borderColor = 'var(--c-border)';
                sel.style.backgroundColor = '#fff';
                sel.style.color = 'var(--c-teks)';
            }, 800);
        });
    }

    // 2. FUNGSI LIVE SEARCH UNTUK TABEL MONITORING
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('cariSls');
        const rows = document.querySelectorAll('.sls-row');
        const noMatchMsg = document.getElementById('noMatchMessage');
        const emptyRow = document.getElementById('emptyRow');

        if(searchInput) {
            searchInput.addEventListener('keyup', function(e) {
                const term = e.target.value.toLowerCase().trim();
                let matchCount = 0;

                // Jangan jalankan search jika tabel kosong dari awal
                if(emptyRow) return;

                rows.forEach(row => {
                    // Hanya cari di dalam elemen teks khusus untuk menghindari input terfilter salah
                    const searchableElements = row.querySelectorAll('.searchable-text');
                    let text = '';
                    searchableElements.forEach(el => {
                        text += el.textContent.toLowerCase() + ' ';
                    });
                    
                    if (text.includes(term)) {
                        row.style.display = '';
                        matchCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Tampilkan pesan "Tidak Ditemukan"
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
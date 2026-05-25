@extends('layouts.app')

@section('title', 'Assign Wilayah Kerja PCL')

@section('breadcrumb')
    <a href="{{ route('home') }}">Beranda</a>
    <span class="sep">/</span>
    <a href="{{ route('import.create') }}">Import Data</a>
    <span class="sep">/</span>
    Assign Wilayah Kerja
@endsection

@section('content')
{{-- TOMBOL KEMBALI & HEADER --}}
<div class="page-header-wrap" style="margin-bottom: 32px;">
    <div style="margin-bottom: 16px;">
        <a href="{{ url()->previous() }}" class="btn-back">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>
    
    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; color: var(--teks); margin-bottom: 8px;">Assign Wilayah Kerja PCL</h1>
            <p style="color: var(--abu); font-size: 15px;">Tentukan rentang wilayah kerja setiap PCL dengan memilih region dari–sampai.</p>
        </div>
        <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <div class="info-badge">
                <span class="label">Total Wilayah</span>
                <span class="value">{{ number_format($totalWilayah) }} SLS</span>
            </div>
            <a href="{{ route('import.create') }}" class="btn-action btn-import">
                📥 Import Data
            </a>
        </div>
    </div>
</div>

@if($totalWilayah === 0)
    <div class="alert alert-warning" style="background: #fffbeb; border: 1px solid #fde68a; color: #b45309; padding: 16px; border-radius: 12px; margin-bottom: 24px;">
        <strong style="font-size:16px;">⚠ Belum ada data wilayah!</strong><br>
        Silakan <a href="{{ route('import.create') }}" style="color:#d97706; text-decoration: underline;">import data</a> terlebih dahulu sebelum melakukan assign wilayah kerja.
    </div>
@endif

{{-- FORM TAMBAH RENTANG --}}
<div class="modern-card">
    <div class="card-header">
        <div class="icon-wrapper">➕</div>
        <h2 style="font-size: 18px; font-weight: 700; margin:0;">Tambah Rentang Wilayah Kerja</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('wilayah-kerja.store') }}" method="POST" id="formAssign">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Petugas Cacah Lapangan (PCL) <span class="req">*</span></label>
                    <select name="pcl_id" id="selectPcl" class="custom-input" required>
                        <option value="">-- Cari dan Pilih PCL --</option>
                        @foreach($pjKudas as $pjk)
                            <optgroup label="🐴 PJ Kuda: {{ $pjk->nama }}">
                                @foreach($pjk->pmls as $pml)
                                    @foreach($pml->pcls as $pcl)
                                        <option value="{{ $pcl->id }}" {{ old('pcl_id') == $pcl->id ? 'selected' : '' }}>
                                            {{ $pcl->nama }} (PML: {{ $pml->nama }})
                                        </option>
                                    @endforeach
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Keterangan <span style="font-weight:400; color:var(--abu);">(opsional)</span></label>
                    <input type="text" name="keterangan" class="custom-input" placeholder="Contoh: RT 01-04 Desa Semelagi Besar" value="{{ old('keterangan') }}">
                </div>
            </div>

            <div class="form-grid" style="margin-top: 20px;">
                <div class="form-group relative">
                    <label class="form-label">Region Dari <span class="req">*</span></label>
                    <input type="text" name="region_dari" id="regionDari" class="custom-input mono-text"
                           placeholder="Cari region awal..." value="{{ old('region_dari') }}"
                           maxlength="20" autocomplete="off" required>
                    <div id="suggestDari" class="suggest-box"></div>
                    @if($regionMin)
                        <div class="hint-text">Region terkecil: <code>{{ $regionMin }}</code></div>
                    @endif
                </div>
                
                <div class="form-group relative">
                    <label class="form-label">Region Sampai <span class="req">*</span></label>
                    <input type="text" name="region_sampai" id="regionSampai" class="custom-input mono-text"
                           placeholder="Cari region akhir..." value="{{ old('region_sampai') }}"
                           maxlength="20" autocomplete="off" required>
                    <div id="suggestSampai" class="suggest-box"></div>
                    @if($regionMax)
                        <div class="hint-text">Region terbesar: <code>{{ $regionMax }}</code></div>
                    @endif
                </div>
            </div>

            {{-- PREVIEW RENTANG --}}
            <div id="previewBox" class="preview-container">
                <div id="previewInfo" class="preview-info"></div>
                <div id="previewList" class="preview-list"></div>
            </div>

            <div class="action-buttons">
                <button type="button" onclick="previewRentang()" class="btn-action btn-outline" id="btnPreview">
                    🔍 Preview Wilayah
                </button>
                <button type="submit" class="btn-action btn-primary" {{ $totalWilayah === 0 ? 'disabled' : '' }}>
                    💾 Simpan Rentang
                </button>
            </div>
        </form>
    </div>
</div>

{{-- DAFTAR PCL & RENTANG YANG SUDAH DI-ASSIGN --}}
<div style="margin-top: 40px; margin-bottom: 16px;">
    <h2 style="font-size: 20px; font-weight: 700; color: var(--teks);">📑 Daftar Wilayah Kerja Ter-Assign</h2>
</div>

@forelse($pjKudas as $pjk)
    <div class="hierarchy-card">
        {{-- LEVEL 1: PJ KUDA --}}
        <div class="pjkuda-header">
            <div class="avatar">{{ strtoupper(substr($pjk->nama, 0, 1)) }}</div>
            <div style="flex: 1;">
                <div style="font-size: 11px; font-weight: 700; color: rgba(255,255,255,0.8); text-transform: uppercase; letter-spacing: 0.5px;">PJ Kuda Area</div>
                <div style="font-size: 16px; font-weight: 700;">{{ $pjk->nama }}</div>
            </div>
        </div>

        <div class="pjkuda-body">
            @foreach($pjk->pmls as $pml)
                {{-- LEVEL 2: PML --}}
                <div class="pml-section">
                    <div class="pml-header">
                        <span style="color: var(--abu); margin-right: 6px;">👤 PML:</span> 
                        <strong>{{ $pml->nama }}</strong>
                    </div>

                    <div class="pcl-list">
                        @foreach($pml->pcls as $pcl)
                            {{-- LEVEL 3: PCL --}}
                            <div class="pcl-item">
                                <div class="pcl-header">
                                    <div style="font-weight: 700; font-size: 14px; color: var(--teks); display:flex; align-items:center; gap:8px;">
                                        📋 {{ $pcl->nama }}
                                        @if($pcl->wilayahKerjas->isNotEmpty())
                                            @php
                                                $totalSls = 0;
                                                foreach ($pcl->wilayahKerjas as $wk) {
                                                    $totalSls += \App\Models\Wilayah::whereBetween('region', [$wk->region_dari, $wk->region_sampai])->count();
                                                }
                                            @endphp
                                            <span class="badge badge-success">{{ $totalSls }} SLS</span>
                                        @else
                                            <span class="badge badge-warning">Belum ada wilayah</span>
                                        @endif
                                    </div>
                                </div>

                                @if($pcl->wilayahKerjas->isNotEmpty())
                                    <div class="rentang-list">
                                        @foreach($pcl->wilayahKerjas as $wk)
                                            <div class="rentang-item">
                                                <div class="rentang-data">
                                                    <span class="mono-text text-blue">
                                                        <span class="text-muted">dari</span> {{ $wk->region_dari }} 
                                                        <span class="text-muted">s/d</span> {{ $wk->region_sampai }}
                                                    </span>
                                                    @if($wk->keterangan)
                                                        <span class="rentang-ket">— {{ $wk->keterangan }}</span>
                                                    @endif
                                                </div>
                                                <form action="{{ route('wilayah-kerja.destroy', $wk) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus rentang ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn-delete">Hapus</button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="empty-state">Belum ada rentang wilayah kerja yang di-assign untuk PCL ini.</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@empty
    <div class="modern-card" style="text-align: center; padding: 40px;">
        <span style="font-size: 40px;">📭</span>
        <p style="color: var(--abu); margin-top: 10px;">Belum ada data struktur lapangan yang tersedia.</p>
    </div>
@endforelse
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    /* VARIABLES & UTILITIES */
    :root {
        --primary: #4f46e5;
        --primary-hover: #4338ca;
        --primary-light: #e0e7ff;
        --danger: #ef4444;
        --danger-light: #fee2e2;
        --warning: #f59e0b;
        --success: #10b981;
        --border-color: #e2e8f0;
        --bg-color: #f8fafc;
        --teks: #0f172a;
        --abu: #64748b;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
    }

    /* BUTTON BACK */
    .btn-back {
        display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: white;
        border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; font-weight: 600;
        color: var(--teks); text-decoration: none; transition: all 0.2s ease; box-shadow: var(--shadow-sm);
    }
    .btn-back:hover { background: var(--bg-color); transform: translateX(-3px); }

    /* INFO BADGE */
    .info-badge { display: flex; align-items: center; background: var(--primary-light); border-radius: 10px; padding: 4px 6px; border: 1px solid rgba(79, 70, 229, 0.2); }
    .info-badge .label { font-size: 12px; color: var(--primary); padding: 4px 8px; }
    .info-badge .value { background: white; color: var(--primary); font-family: 'DM Mono', monospace; font-weight: 700; font-size: 13px; padding: 6px 12px; border-radius: 6px; box-shadow: var(--shadow-sm); }

    /* CARDS */
    .modern-card { background: white; border-radius: 16px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); overflow: hidden; }
    .modern-card .card-header { background: #fafafa; padding: 20px 24px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; gap: 12px; }
    .icon-wrapper { width: 36px; height: 36px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 16px; }
    .modern-card .card-body { padding: 24px; }

    /* FORMS */
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .form-group { margin-bottom: 0; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--teks); margin-bottom: 8px; }
    .req { color: var(--danger); }
    .custom-input { width: 100%; padding: 12px 16px; font-size: 14px; border: 1px solid var(--border-color); border-radius: 10px; transition: all 0.2s ease; background: white; }
    .custom-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79,70,229,0.1); outline: none; }
    .mono-text { font-family: 'DM Mono', monospace; letter-spacing: 0.5px; }
    .hint-text { font-size: 11px; color: var(--abu); margin-top: 6px; }
    .hint-text code { background: var(--bg-color); padding: 2px 6px; border-radius: 4px; font-family: 'DM Mono', monospace; }

    /* KUSTOMISASI SELECT2 AGAR MATCH DENGAN CUSTOM-INPUT */
    .select2-container--default .select2-selection--single {
        height: auto;
        padding: 10px 16px;
        font-size: 14px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        background-color: white;
        transition: all 0.2s ease;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 0;
        color: var(--teks);
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        top: 0;
        right: 12px;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        outline: none;
    }
    .select2-results__group {
        background-color: #f1f5f9;
        color: var(--teks);
        font-weight: 700;
        font-size: 12px;
        padding: 8px 12px;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: var(--primary);
    }

    /* BUTTONS */
    .action-buttons { display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap; }
    .btn-action { padding: 12px 20px; font-size: 14px; font-weight: 600; border-radius: 10px; cursor: pointer; transition: all 0.2s ease; display: inline-flex; align-items: center; justify-content: center; border: none; }
    .btn-primary { background: var(--primary); color: white; box-shadow: 0 4px 12px rgba(79,70,229,0.2); }
    .btn-primary:hover:not(:disabled) { background: var(--primary-hover); transform: translateY(-1px); }
    .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }
    .btn-outline { background: white; border: 1px solid var(--border-color); color: var(--teks); }
    .btn-outline:hover { background: var(--bg-color); }
    .btn-import { text-decoration: none; border: 1px solid var(--border-color); background: white; color: var(--teks); }
    .btn-import:hover { border-color: var(--primary); color: var(--primary); }

    /* AUTOCOMPLETE BOX */
    .relative { position: relative; }
    .suggest-box { display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; background: white; border: 1px solid var(--border-color); border-radius: 10px; box-shadow: var(--shadow-md); z-index: 50; max-height: 250px; overflow-y: auto; }
    .suggest-item { padding: 10px 16px; cursor: pointer; border-bottom: 1px solid var(--bg-color); transition: background 0.1s; }
    .suggest-item:last-child { border-bottom: none; }
    .suggest-item:hover { background: var(--primary-light); }
    .suggest-item .region-code { font-family: 'DM Mono', monospace; font-weight: 700; color: var(--primary); font-size: 13px; display: block; }
    .suggest-item .region-nama { color: var(--abu); font-size: 11px; margin-top: 2px; display: block; }

    /* PREVIEW BOX */
    .preview-container { display: none; margin-top: 24px; background: #f8fafc; border: 1px dashed var(--border-color); border-radius: 12px; padding: 20px; }
    .preview-info { font-size: 14px; color: var(--teks); margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color); }
    .preview-list { display: flex; flex-direction: column; gap: 6px; }
    .preview-item { font-size: 12px; background: white; padding: 8px 12px; border-radius: 8px; border: 1px solid var(--border-color); display: flex; gap: 12px; }

    /* HIERARCHY STYLES (LIST RENTANG) */
    .hierarchy-card { background: white; border-radius: 16px; border: 1px solid var(--border-color); margin-bottom: 24px; overflow: hidden; box-shadow: var(--shadow-sm); }
    .pjkuda-header { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 16px 20px; color: white; display: flex; align-items: center; gap: 16px; }
    .pjkuda-header .avatar { width: 44px; height: 44px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: 800; border: 1px solid rgba(255,255,255,0.2); }
    .pml-section { border-bottom: 3px solid var(--bg-color); }
    .pml-section:last-child { border-bottom: none; }
    .pml-header { background: #f1f5f9; padding: 12px 20px; font-size: 13px; border-bottom: 1px solid var(--border-color); }
    .pcl-item { padding: 16px 20px; border-bottom: 1px solid var(--border-color); }
    .pcl-item:last-child { border-bottom: none; }
    .pcl-header { margin-bottom: 12px; }
    
    .badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; }
    .badge-success { background: #d1fae5; color: #065f46; }
    .badge-warning { background: #fef3c7; color: #92400e; font-weight: 600; }
    
    .rentang-list { display: flex; flex-direction: column; gap: 8px; padding-left: 28px; }
    .rentang-item { display: flex; justify-content: space-between; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 12px; flex-wrap: wrap; gap: 10px; }
    .rentang-item:hover { border-color: var(--primary-light); background: white; }
    .text-blue { color: var(--primary); }
    .text-muted { color: var(--abu); font-family: 'Plus Jakarta Sans', sans-serif; font-size: 11px; }
    .rentang-ket { font-size: 12px; color: var(--abu); margin-left: 8px; font-style: italic; }
    
    .btn-delete { background: white; border: 1px solid var(--danger-light); color: var(--danger); padding: 4px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
    .btn-delete:hover { background: var(--danger); color: white; border-color: var(--danger); }
    .empty-state { padding-left: 28px; font-size: 12px; color: var(--abu); font-style: italic; }

    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; gap: 16px; }
        .rentang-item { flex-direction: column; align-items: flex-start; }
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;

    // ── INISIALISASI SELECT2 UNTUK PCL ──
    $(document).ready(function() {
        $('#selectPcl').select2({
            placeholder: "-- Cari dan Pilih PCL --",
            allowClear: true,
            width: '100%',
            language: {
                noResults: function() {
                    return "PCL tidak ditemukan";
                }
            }
        });
    });

    // ── AUTOCOMPLETE REGION ──
    function buatAutocomplete(inputId, suggestId) {
        const input   = document.getElementById(inputId);
        const suggest = document.getElementById(suggestId);
        let timer;

        input.addEventListener('input', () => {
            clearTimeout(timer);
            const q = input.value.trim();
            if (q.length < 3) { suggest.style.display = 'none'; return; }

            timer = setTimeout(async () => {
                const res  = await fetch(`{{ route('wilayah-kerja.cari') }}?q=${encodeURIComponent(q)}`);
                const data = await res.json();

                if (!data.length) { suggest.style.display = 'none'; return; }

                suggest.innerHTML = data.map(w => `
                    <div class="suggest-item" onclick="pilihRegion('${inputId}','${suggestId}','${w.region}')">
                        <span class="region-code">${w.region}</span>
                        <span class="region-nama">${w.nmsls || w.nmsubsls || ''} — ${w.nmdesa || ''}, ${w.nmkec || ''}</span>
                    </div>
                `).join('');
                suggest.style.display = 'block';
            }, 300);
        });

        document.addEventListener('click', e => {
            if (!input.contains(e.target) && !suggest.contains(e.target)) {
                suggest.style.display = 'none';
            }
        });
    }

    function pilihRegion(inputId, suggestId, region) {
        document.getElementById(inputId).value = region;
        document.getElementById(suggestId).style.display = 'none';
    }

    buatAutocomplete('regionDari',   'suggestDari');
    buatAutocomplete('regionSampai', 'suggestSampai');

    // ── PREVIEW RENTANG ──
    async function previewRentang() {
        const dari   = document.getElementById('regionDari').value.trim();
        const sampai = document.getElementById('regionSampai').value.trim();

        if (!dari || !sampai) {
            alert('Isi region dari dan sampai terlebih dahulu.');
            return;
        }

        const btn = document.getElementById('btnPreview');
        btn.textContent = '⏳ Mengecek...';
        btn.disabled    = true;

        try {
            const res = await fetch('{{ route('wilayah-kerja.preview') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ region_dari: dari, region_sampai: sampai }),
            });

            const data = await res.json();

            if (!res.ok) {
                alert(data.error || 'Terjadi kesalahan.');
                return;
            }

            const box  = document.getElementById('previewBox');
            const info = document.getElementById('previewInfo');
            const list = document.getElementById('previewList');

            info.innerHTML = `Ditemukan <strong style="color:var(--primary); font-size:16px;">${data.jumlah.toLocaleString('id-ID')} SLS</strong> dalam rentang ini.`;

            if (data.jumlah === 0) {
                list.innerHTML = '<span style="color:var(--danger); font-weight:600;">⚠ Tidak ada wilayah dalam rentang ini. Periksa kembali kode region Anda.</span>';
            } else {
                list.innerHTML = `
                    <div style="font-size:12px; color:var(--abu); margin-bottom:8px; font-weight:600;">Sampel 10 data pertama:</div>
                    ${data.wilayahs.map(w => `
                        <div class="preview-item">
                            <span style="color:var(--primary); font-family:'DM Mono',monospace; font-weight:600;">${w.region}</span>
                            <span style="color:var(--abu);">${w.nmsls || w.nmsubsls || ''} — ${w.nmdesa || ''}, ${w.nmkec || ''}</span>
                        </div>
                    `).join('')}
                    ${data.ada_lagi ? `<div style="font-size:12px; color:var(--primary); font-weight:600; padding:8px 4px;">+ ${(data.jumlah - 10).toLocaleString('id-ID')} SLS lainnya...</div>` : ''}
                `;
            }

            box.style.display = 'block';
        } finally {
            btn.innerHTML = '🔍 Preview Wilayah';
            btn.disabled    = false;
        }
    }
</script>
@endpush
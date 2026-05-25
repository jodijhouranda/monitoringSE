@extends('layouts.app')

@section('title', 'Karken Pengawasan')

@section('breadcrumb')
<a href="{{ route('dashboard') }}" class="hover-link">Dashboard</a>
<span class="sep">/</span>
<span class="current">Karken Pengawasan</span>
@endsection

@section('content')
<div class="karken-wrapper">
    {{-- HEADER --}}
    <div class="page-header">
        <div class="header-text">
            <h1>🔍 Karken Pengawasan</h1>
            <p>Catat hasil pengawasan lapangan yang dilakukan PJ Kuda.</p>
        </div>
        <div class="header-action">
            <a href="{{ route('dashboard') }}" class="btn-outline-modern">
                <span class="icon">←</span> Kembali
            </a>
        </div>
    </div>

    <div class="karken-grid">
        {{-- BAGIAN KIRI: FORM TAMBAH --}}
        <div class="karken-card">
            <div class="card-title">
                <h2>➕ Tambah Pengawasan</h2>
            </div>
            
            <form action="{{ route('karken.pengawasan.store') }}" method="POST" enctype="multipart/form-data" class="karken-form">
                @csrf

                <div class="form-group">
                    <label class="form-label">SLS yang Diawasi <span class="req">*</span></label>
                    <select name="wilayah_id" class="form-control" required>
                        <option value="">-- Pilih SLS --</option>
                        @foreach($wilayahs as $w)
                            <option value="{{ $w->id }}" {{ old('wilayah_id') == $w->id ? 'selected' : '' }}>
                                {{ $w->nmsls ?? $w->nmsubsls ?? '-' }}
                                @if($w->nmdesa) — {{ $w->nmdesa }}@endif
                            </option>
                        @endforeach
                    </select>
                    @error('wilayah_id')<div class="error-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group grid-2-col">
                    <div>
                        <label class="form-label">Tanggal Pengawasan <span class="req">*</span></label>
                        <input type="date" name="tanggal_pengawasan" class="form-control"
                               value="{{ old('tanggal_pengawasan', date('Y-m-d')) }}" required>
                        @error('tanggal_pengawasan')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label">Jml Ruta Diawasi <span class="req">*</span></label>
                        <input type="number" name="jumlah_ruta_diawasi" class="form-control"
                               value="{{ old('jumlah_ruta_diawasi', 0) }}" min="0" required>
                        @error('jumlah_ruta_diawasi')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Temuan Lapangan</label>
                    <textarea name="temuan_lapangan" class="form-control" rows="4"
                              placeholder="Tuliskan temuan atau catatan di lapangan...">{{ old('temuan_lapangan') }}</textarea>
                    @error('temuan_lapangan')<div class="error-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Dokumentasi</label>
                    <div class="file-upload-wrapper">
                        <input type="file" name="foto_dokumentasi" class="form-control file-input"
                               accept="image/*" id="inputFoto">
                        <div class="file-help">Format: JPG, PNG, WEBP. Maks 5MB.</div>
                    </div>
                    
                    {{-- Preview foto --}}
                    <div id="previewWrap" class="preview-container" style="display:none;">
                        <img id="previewImg" class="preview-img">
                    </div>
                    @error('foto_dokumentasi')<div class="error-msg">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn-primary">💾 Simpan Pengawasan</button>
            </form>
        </div>

        {{-- BAGIAN KANAN: RIWAYAT PENGAWASAN --}}
        <div class="karken-card riwayat-card">
            <div class="card-title riwayat-title-flex">
                <h2>📋 Riwayat Pengawasan</h2>
                <span class="badge-count">{{ $riwayat->count() }} data</span>
            </div>

            @if($riwayat->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">📂</div>
                    <h3>Belum Ada Data</h3>
                    <p>Catatan pengawasan lapangan akan muncul di sini setelah Anda menambahkannya.</p>
                </div>
            @else
                <div class="riwayat-container">
                    @foreach($riwayat as $r)
                        <div class="riwayat-item">
                            <div class="riwayat-header">
                                <div class="riwayat-info">
                                    <div class="riwayat-name">
                                        {{ $r->wilayah?->nmsls ?? $r->wilayah?->nmsubsls ?? '-' }}
                                    </div>
                                    <div class="riwayat-meta">
                                        <span class="meta-badge">📅 {{ \Carbon\Carbon::parse($r->tanggal_pengawasan)->format('d M Y') }}</span>
                                        <span class="meta-badge">🏠 {{ $r->jumlah_ruta_diawasi }} ruta</span>
                                    </div>
                                </div>
                                
                                @if($r->foto_dokumentasi)
                                    <div class="riwayat-foto">
                                        <a href="{{ Storage::url($r->foto_dokumentasi) }}" target="_blank" title="Lihat Foto">
                                            <img src="{{ Storage::url($r->foto_dokumentasi) }}" alt="Dokumentasi">
                                        </a>
                                    </div>
                                @endif
                            </div>
                            
                            @if($r->temuan_lapangan)
                                <div class="riwayat-note">
                                    <strong>Catatan:</strong> {{ $r->temuan_lapangan }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@500;600&display=swap');

    /* SCOPED CSS KHUSUS HALAMAN KARKEN */
    .karken-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
        --c-biru: #4f46e5;
        --c-biru-light: #e0e7ff;
        --c-biru-hover: #4338ca;
        --c-merah: #ef4444;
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
    .header-action { display: flex; gap: 12px; flex-wrap: wrap; }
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
    .btn-outline-modern:hover { background: var(--c-abu-light); border-color: #cbd5e1; }

    /* MAIN GRID */
    .karken-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        align-items: start;
    }

    /* KARTU GENERAL */
    .karken-card {
        background: var(--c-bg-card);
        border: 1px solid var(--c-border);
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 4px 12px -4px rgba(0,0,0,0.02);
    }
    .card-title { margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--c-border); }
    .card-title h2 { font-size: 18px; font-weight: 800; margin: 0; }

    /* FORM STYLES */
    .form-group { margin-bottom: 20px; }
    .grid-2-col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px; }
    .req { color: var(--c-merah); }
    
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--c-border);
        border-radius: 12px;
        font-family: inherit;
        font-size: 14px;
        background: #fff;
        color: var(--c-teks);
        transition: all 0.2s ease;
        box-sizing: border-box;
    }
    .form-control:focus { outline: none; border-color: var(--c-biru); box-shadow: 0 0 0 4px var(--c-biru-light); }
    .file-input { padding: 9px 12px; }
    .file-help { font-size: 12px; color: var(--c-abu); margin-top: 6px; }
    .error-msg { color: var(--c-merah); font-size: 12px; font-weight: 500; margin-top: 6px; }

    .preview-container { margin-top: 12px; }
    .preview-img { width: 100%; max-height: 200px; object-fit: cover; border-radius: 12px; border: 1px solid var(--c-border); }

    .btn-primary {
        background: var(--c-biru);
        color: white;
        border: none;
        width: 100%;
        padding: 14px 24px;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-primary:hover { background: var(--c-biru-hover); transform: translateY(-2px); box-shadow: 0 8px 16px -4px rgba(79, 70, 229, 0.2); }

    /* RIWAYAT STYLES */
    .riwayat-title-flex { display: flex; justify-content: space-between; align-items: center; }
    .badge-count { font-size: 13px; font-weight: 600; font-family: 'DM Mono', monospace; background: var(--c-abu-light); color: var(--c-abu); padding: 4px 12px; border-radius: 20px; }
    
    .riwayat-container { max-height: 650px; overflow-y: auto; padding-right: 8px; display: flex; flex-direction: column; gap: 16px; }
    .riwayat-item {
        border: 1px solid var(--c-border);
        border-radius: 16px;
        padding: 16px;
        transition: border-color 0.2s ease;
    }
    .riwayat-item:hover { border-color: var(--c-biru); }
    
    .riwayat-header { display: flex; justify-content: space-between; gap: 12px; align-items: flex-start; }
    .riwayat-info { flex: 1; }
    .riwayat-name { font-weight: 700; font-size: 15px; line-height: 1.4; margin-bottom: 8px; }
    .riwayat-meta { display: flex; flex-wrap: wrap; gap: 8px; }
    .meta-badge { font-size: 12px; font-weight: 500; background: var(--c-abu-light); color: var(--c-abu); padding: 4px 10px; border-radius: 8px; }
    
    .riwayat-foto img { width: 64px; height: 64px; object-fit: cover; border-radius: 12px; border: 1px solid var(--c-border); transition: transform 0.2s ease; }
    .riwayat-foto img:hover { transform: scale(1.05); }

    .riwayat-note { margin-top: 12px; padding-top: 12px; border-top: 1px dashed var(--c-border); font-size: 13px; line-height: 1.6; color: var(--c-abu); }
    .riwayat-note strong { color: var(--c-teks); }

    /* EMPTY STATE */
    .empty-state { background: var(--c-abu-light); border: 2px dashed var(--c-border); border-radius: 20px; padding: 48px 20px; text-align: center; color: var(--c-abu); }
    .empty-icon { font-size: 40px; margin-bottom: 12px; opacity: 0.8; }
    .empty-state h3 { font-size: 16px; font-weight: 700; color: var(--c-teks); margin-bottom: 8px; }
    .empty-state p { font-size: 14px; margin: 0; line-height: 1.5; }

    /* CUSTOM SCROLLBAR */
    .riwayat-container::-webkit-scrollbar { width: 6px; }
    .riwayat-container::-webkit-scrollbar-track { background: transparent; }
    .riwayat-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .riwayat-container::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    /* RESPONSIVE */
    @media (max-width: 992px) {
        .karken-grid { grid-template-columns: 1fr; }
        .riwayat-container { max-height: unset; overflow: visible; }
    }
    @media (max-width: 640px) {
        .page-header { flex-direction: column; align-items: flex-start; }
        .header-action { width: 100%; }
        .btn-outline-modern { width: 100%; justify-content: center; }
        .karken-card { padding: 20px; }
        .grid-2-col { grid-template-columns: 1fr; }
    }
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('inputFoto').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewWrap').style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
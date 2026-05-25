@extends('layouts.app')

@section('title', 'Karken Pemeriksaan')

@section('breadcrumb')
<a href="{{ route('dashboard') }}" class="hover-link">Dashboard</a>
<span class="sep">/</span>
<span class="current">Karken Pemeriksaan</span>
@endsection

@section('content')
<div class="karken-wrapper">
    {{-- HEADER --}}
    <div class="page-header">
        <div class="header-text">
            <h1>✅ Karken Pemeriksaan</h1>
            <p>Periksa kesesuaian data yang dikumpulkan oleh Pengawas Mutu Lapangan (PML).</p>
        </div>
        <div class="header-action">
            <a href="{{ route('dashboard') }}" class="btn-outline-modern">
                <span class="icon">←</span> Kembali
            </a>
        </div>
    </div>

    {{-- PILIH PML --}}
    <div class="karken-card mb-24">
        <div class="pml-selector">
            <label class="selector-label">Pilih Tim PML:</label>
            <div class="pml-buttons">
                @foreach($pmls as $p)
                @php
                    $sudahIsi = $riwayat->firstWhere('pml_id', $p->id);
                @endphp
                <button type="button"
                    onclick="pilihPml({{ $p->id }}, '{{ addslashes($p->nama) }}')"
                    class="btn-pilih {{ $sudahIsi ? 'btn-pilih-success' : 'btn-pilih-outline' }}"
                    id="btnPml{{ $p->id }}">
                    {{ $sudahIsi ? '✓' : '' }} {{ $p->nama }}
                </button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- FORM KUESIONER --}}
    <form action="{{ route('karken.pemeriksaan.store') }}" method="POST" id="formPemeriksaan" style="display:none;" class="karken-form mb-24">
        @csrf
        <input type="hidden" name="pml_id" id="inputPmlId">

        <div class="karken-card p-0">
            <div class="card-header-flex">
                <h2>Formulir Pemeriksaan — <span id="labelPml" class="text-biru"></span></h2>
                <button type="submit" class="btn-primary btn-sm">💾 Simpan</button>
            </div>

            {{-- Info Banner --}}
            <div class="info-banner">
                ℹ️ Centang <strong>Sesuai</strong> atau <strong>Tidak Sesuai</strong> untuk setiap rincian, lalu isi catatan jika diperlukan.
            </div>

            <div class="tabel-wrap">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th style="width:90px;">Rincian</th>
                            <th>Deskripsi</th>
                            <th style="text-align:center; width:90px;">Sesuai</th>
                            <th style="text-align:center; width:110px;">Tidak Sesuai</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rincians as $blokKey => $blok)
                        {{-- HEADER BLOK --}}
                        <tr class="blok-header">
                            <td colspan="5">
                                {{ $blok['label'] }}
                            </td>
                        </tr>

                        @foreach($blok['items'] as $key => $item)
                        <tr class="baris-rincian" data-key="{{ $key }}">
                            <td class="rincian-kode">
                                {{ $item['rincian'] }}
                            </td>
                            <td class="rincian-desc">
                                {{ $item['deskripsi'] }}
                            </td>
                            <td style="text-align:center;">
                                <div class="checkbox-wrapper">
                                    <input type="checkbox"
                                        name="{{ $key }}_sesuai"
                                        id="chk_{{ $key }}_sesuai"
                                        value="1"
                                        class="chk-sesuai"
                                        onchange="handleCheck(this, '{{ $key }}', 'sesuai')">
                                </div>
                            </td>
                            <td style="text-align:center;">
                                <div class="checkbox-wrapper">
                                    <input type="checkbox"
                                        name="{{ $key }}_tidak_sesuai"
                                        id="chk_{{ $key }}_tidak"
                                        value="1"
                                        class="chk-tidak"
                                        onchange="handleCheck(this, '{{ $key }}', 'tidak_sesuai')">
                                </div>
                            </td>
                            <td>
                                <input type="text"
                                    name="{{ $key }}_catatan"
                                    id="cat_{{ $key }}"
                                    class="form-control-sm"
                                    placeholder="Contoh: sudah diperbaiki...">
                            </td>
                        </tr>
                        @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <button type="button" onclick="resetForm()" class="btn-outline">↺ Reset</button>
                <button type="submit" class="btn-primary">💾 Simpan Pemeriksaan</button>
            </div>
        </div>
    </form>

    {{-- RIWAYAT --}}
    @if($riwayat->isNotEmpty())
    <div class="karken-card p-0 mt-24">
        <div class="card-header-flex">
            <h2>📋 Riwayat Pemeriksaan</h2>
        </div>
        <div class="tabel-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Nama PML</th>
                        <th style="text-align:center;">Total Rincian Sesuai</th>
                        <th style="text-align:center;">Tidak Sesuai</th>
                        <th>Terakhir Diisi</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat as $r)
                    @php
                    $keys = ['r13g','r13h','r16','r17','r24','r26_r30','r27_r31','r28_r32',
                    'r1','r5','r9','r19','r22','r23','r35','r36'];
                    $totalSesuai = collect($keys)->filter(fn($k) => $r->{$k.'_sesuai'})->count();
                    $totalTidak = collect($keys)->filter(fn($k) => $r->{$k.'_tidak_sesuai'})->count();
                    @endphp
                    <tr>
                        <td><strong>{{ $r->pml->nama }}</strong></td>
                        <td style="text-align:center;">
                            <span class="badge-status badge-success">{{ $totalSesuai }}</span>
                        </td>
                        <td style="text-align:center;">
                            <span class="badge-status {{ $totalTidak > 0 ? 'badge-danger' : 'badge-success' }}">{{ $totalTidak }}</span>
                        </td>
                        <td class="text-meta">
                            {{ $r->updated_at->format('d M Y, H:i') }}
                        </td>
                        <td style="text-align:right;">
                            <button type="button"
                                onclick="muatData({{ $r->pml_id }}, '{{ addslashes($r->pml->nama) }}', {{ $r->toJson() }})"
                                class="btn-outline-sm">✏️ Edit</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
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
        --c-hijau: #10b981;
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
    .header-text p { color: var(--c-abu); font-size: 15px; margin: 0; }

    /* TOMBOL KEMBALI */
    .header-action { display: flex; gap: 12px; flex-wrap: wrap; }
    .btn-outline-modern {
        background: white; color: var(--c-teks); padding: 10px 20px;
        border: 1px solid var(--c-border); border-radius: 12px;
        font-weight: 600; font-size: 14px; text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
        transition: all 0.2s ease;
    }
    .btn-outline-modern:hover { background: var(--c-abu-light); border-color: #cbd5e1; }

    /* CARD STYLES */
    .karken-card {
        background: var(--c-bg-card);
        border: 1px solid var(--c-border);
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 4px 12px -4px rgba(0,0,0,0.02);
        overflow: hidden;
    }
    .p-0 { padding: 0; }
    .mb-24 { margin-bottom: 24px; }
    .mt-24 { margin-top: 24px; }

    .card-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid var(--c-border);
        flex-wrap: wrap;
        gap: 16px;
    }
    .card-header-flex h2 { font-size: 18px; font-weight: 800; margin: 0; }
    .text-biru { color: var(--c-biru); }

    /* PML SELECTOR */
    .pml-selector { display: flex; align-items: flex-start; gap: 16px; flex-wrap: wrap; }
    .selector-label { font-weight: 700; font-size: 15px; margin-top: 8px; white-space: nowrap; }
    .pml-buttons { display: flex; gap: 10px; flex-wrap: wrap; flex: 1; }
    
    .btn-pilih {
        padding: 8px 16px; border-radius: 12px; font-weight: 600; font-size: 14px;
        cursor: pointer; transition: all 0.2s; border: 1px solid transparent; font-family: inherit;
    }
    .btn-pilih-outline {
        background: white; color: var(--c-teks); border-color: var(--c-border);
    }
    .btn-pilih-outline:hover { background: var(--c-abu-light); border-color: #cbd5e1; }
    .btn-pilih-success {
        background: #ecfdf5; color: #065f46; border-color: #a7f3d0;
    }
    
    /* BUTTONS */
    .btn-primary {
        background: var(--c-biru); color: white; border: none; padding: 10px 20px;
        border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; transition: all 0.2s;
    }
    .btn-primary:hover { background: var(--c-biru-hover); transform: translateY(-1px); }
    .btn-sm { padding: 8px 16px; font-size: 13px; }
    
    .btn-outline {
        background: white; color: var(--c-teks); border: 1px solid var(--c-border);
        padding: 10px 20px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    }
    .btn-outline:hover { background: var(--c-abu-light); }
    .btn-outline-sm {
        background: white; color: var(--c-teks); border: 1px solid var(--c-border);
        padding: 6px 12px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    }
    .btn-outline-sm:hover { background: var(--c-abu-light); }

    /* FORM & TABLE */
    .info-banner {
        background: var(--c-biru-light); color: var(--c-biru-hover);
        padding: 14px 24px; border-bottom: 1px solid var(--c-border);
        font-size: 13.5px; line-height: 1.5;
    }

    .tabel-wrap { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .modern-table { width: 100%; border-collapse: collapse; min-width: 700px; text-align: left; }
    .modern-table th {
        background: #f8fafc; font-weight: 700; font-size: 13px; color: var(--c-abu);
        padding: 14px 16px; border-bottom: 2px solid var(--c-border); white-space: nowrap;
    }
    .modern-table td { padding: 12px 16px; border-bottom: 1px solid var(--c-border); vertical-align: middle; }
    .modern-table tbody tr:hover { background: #f8fafc; }

    .blok-header td { background: var(--c-abu); color: white; font-weight: 700; font-size: 13px; padding: 10px 16px; letter-spacing: 0.5px; }
    .rincian-kode { font-family: 'DM Mono', monospace; font-weight: 600; font-size: 13px; color: var(--c-teks); white-space: nowrap; }
    .rincian-desc { font-size: 13.5px; line-height: 1.5; color: var(--c-teks); }

    .checkbox-wrapper input[type="checkbox"] { width: 20px; height: 20px; cursor: pointer; margin: 0; }
    .chk-sesuai { accent-color: var(--c-hijau); }
    .chk-tidak { accent-color: var(--c-merah); }

    .form-control-sm {
        width: 100%; padding: 8px 12px; border: 1px solid var(--c-border);
        border-radius: 8px; font-family: inherit; font-size: 13px; color: var(--c-teks);
        transition: all 0.2s ease; box-sizing: border-box;
    }
    .form-control-sm:focus { outline: none; border-color: var(--c-biru); box-shadow: 0 0 0 3px var(--c-biru-light); }

    .form-actions { display: flex; justify-content: flex-end; gap: 12px; padding: 20px 24px; background: #fff; }

    /* HISTORY BADGES */
    .badge-status { font-family: 'DM Mono', monospace; font-size: 13px; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
    .badge-success { background: #d1fae5; color: #065f46; }
    .badge-danger { background: #fee2e2; color: #991b1b; }
    .text-meta { font-size: 13px; color: var(--c-abu); }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .page-header { flex-direction: column; align-items: flex-start; }
        .header-action { width: 100%; }
        .btn-outline-modern { width: 100%; justify-content: center; }
        
        .pml-selector { flex-direction: column; gap: 12px; }
        .pml-buttons { width: 100%; }
        .btn-pilih { flex: 1 1 calc(50% - 5px); text-align: center; }

        .card-header-flex { flex-direction: column; align-items: flex-start; }
        .card-header-flex .btn-primary { width: 100%; margin-top: 8px; }

        .form-actions { flex-direction: column-reverse; }
        .form-actions button { width: 100%; }
    }
</style>
@endpush

@push('scripts')
<script>
    // Data riwayat dari server (untuk pre-fill saat edit)
    const riwayatData = @json($riwayat->keyBy('pml_id'));

    function pilihPml(id, nama) {
        document.getElementById('inputPmlId').value = id;
        document.getElementById('labelPml').textContent = nama;
        document.getElementById('formPemeriksaan').style.display = 'block';

        // Hapus highlight aktif dari semua tombol, lalu tambahkan ke tombol yang ditekan
        document.querySelectorAll('.btn-pilih').forEach(btn => {
            if(!btn.classList.contains('btn-pilih-success')) {
                btn.style.borderColor = 'var(--c-border)';
                btn.style.background = 'white';
            }
        });
        const currentBtn = document.getElementById('btnPml' + id);
        if(!currentBtn.classList.contains('btn-pilih-success')) {
            currentBtn.style.borderColor = 'var(--c-biru)';
            currentBtn.style.background = 'var(--c-biru-light)';
        }

        // Pre-fill jika sudah ada data
        resetForm();
        if (riwayatData[id]) {
            muatData(id, nama, riwayatData[id]);
        }

        // Scroll ke form
        document.getElementById('formPemeriksaan').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    function muatData(pmlId, nama, data) {
        pilihPmlSilent(pmlId, nama);

        const keys = ['r13g', 'r13h', 'r16', 'r17', 'r24', 'r26_r30', 'r27_r31', 'r28_r32',
            'r1', 'r5', 'r9', 'r19', 'r22', 'r23', 'r35', 'r36'
        ];
        keys.forEach(k => {
            const chkS = document.getElementById('chk_' + k + '_sesuai');
            const chkT = document.getElementById('chk_' + k + '_tidak');
            const cat = document.getElementById('cat_' + k);
            if (chkS) chkS.checked = !!data[k + '_sesuai'];
            if (chkT) chkT.checked = !!data[k + '_tidak_sesuai'];
            if (cat) cat.value = data[k + '_catatan'] || '';
        });
        
        // Scroll to form smoothly
        document.getElementById('formPemeriksaan').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    function pilihPmlSilent(id, nama) {
        document.getElementById('inputPmlId').value = id;
        document.getElementById('labelPml').textContent = nama;
        document.getElementById('formPemeriksaan').style.display = 'block';
    }

    function resetForm() {
        const keys = ['r13g', 'r13h', 'r16', 'r17', 'r24', 'r26_r30', 'r27_r31', 'r28_r32',
            'r1', 'r5', 'r9', 'r19', 'r22', 'r23', 'r35', 'r36'
        ];
        keys.forEach(k => {
            const s = document.getElementById('chk_' + k + '_sesuai');
            const t = document.getElementById('chk_' + k + '_tidak');
            const c = document.getElementById('cat_' + k);
            if (s) s.checked = false;
            if (t) t.checked = false;
            if (c) c.value = '';
        });
    }

    // Jika centang Sesuai → un-centang Tidak Sesuai (dan sebaliknya)
    function handleCheck(el, key, tipe) {
        if (!el.checked) return;
        const lawan = tipe === 'sesuai' ?
            document.getElementById('chk_' + key + '_tidak') :
            document.getElementById('chk_' + key + '_sesuai');
        if (lawan) lawan.checked = false;
    }
</script>
@endpush
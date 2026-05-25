@extends('layouts.app')

@section('title', 'Import Data Wilayah')

@section('breadcrumb')
    <a href="{{ route('home') }}">Beranda</a>
    <span class="sep">/</span>
    Import Data Wilayah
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
            <h1 style="font-size: 28px; font-weight: 800; color: var(--teks); margin-bottom: 8px;">Import Data Wilayah</h1>
            <p style="color: var(--abu); font-size: 15px; max-width: 800px;">
                Upload file Excel/CSV berisi data wilayah (SLS). Data bersifat global. Assign wilayah ke PCL dilakukan di tahap selanjutnya dengan menekan tombol <strong>Lanjut: Assign Wilayah Kerja PCL</strong>.
            </p>
        </div>
    </div>
</div>

<div class="dashboard-grid">

    {{-- KIRI: FORM UPLOAD --}}
    <div class="main-column">
        <div class="modern-card">
            <div class="card-header">
                <div class="icon-wrapper">📥</div>
                <h2 style="font-size: 18px; font-weight: 700; margin:0;">Upload File Data</h2>
            </div>
            
            <div class="card-body">
                {{-- INFO DATA SAAT INI --}}
                <div class="info-banner">
                    <div class="info-content">
                        <span class="info-label">Data wilayah saat ini:</span>
                        <div class="info-value">
                            {{ number_format($totalWilayah) }} <span class="unit">SLS</span>
                        </div>
                        @if($regionMin && $regionMax)
                            <div class="info-range">
                                <span>{{ $regionMin }}</span> <span style="opacity:0.5;">s/d</span> <span>{{ $regionMax }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="info-icon">🗺️</div>
                </div>

                <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group" style="margin-bottom: 24px;">
                        <label class="form-label">Pilih File Excel / CSV <span class="req">*</span></label>
                        <div class="file-drop-area">
                            <span class="file-icon">📄</span>
                            <span class="file-msg">Klik untuk memilih file (.xlsx, .xls, .csv)</span>
                            <span class="file-limit">Maksimal ukuran file: 20MB</span>
                            <input type="file" name="file" class="file-input" accept=".xlsx,.xls,.csv" required id="inputFile">
                        </div>
                    </div>

                    <div class="helper-box">
                        <strong class="helper-title">Kolom yang dikenali sistem:</strong>
                        <div class="tag-list">
                            @foreach(['region','kdprov','nmprov','kdkab','nmkab','kdkec','nmkec','kddesa','nmdesa','kdsls','nmsls','kdsubsls','nmsubsls','jumlah_target'] as $col)
                                <span class="col-tag">{{ $col }}</span>
                            @endforeach
                        </div>
                        <div class="helper-warning">
                            ⚠ Kolom <code>region</code> wajib ada dan harus unik (kode 16 digit).
                        </div>
                    </div>

                    <button type="submit" class="btn-action btn-primary w-100" id="btnUpload">
                        📤 Upload & Import Data
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- KANAN: RIWAYAT IMPORT --}}
    <div class="side-column">
        <div class="modern-card">
            <div class="card-header" style="justify-content: space-between;">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="icon-wrapper" style="background:#f1f5f9; color:var(--abu);">📋</div>
                    <h2 style="font-size: 18px; font-weight: 700; margin:0;">Riwayat Import</h2>
                </div>
                <span style="font-size:12px; color:var(--abu); font-weight:600;">10 Terbaru</span>
            </div>

            <div class="history-list">
                @if($riwayat->isEmpty())
                    <div class="empty-state">
                        <span style="font-size:32px; display:block; margin-bottom:8px;">📭</span>
                        Belum ada riwayat import data.
                    </div>
                @else
                    @foreach($riwayat as $r)
                        <div class="history-item">
                            <div class="history-header">
                                <div class="file-name">📄 {{ $r->nama_file }}</div>
                                <span class="status-badge status-{{ $r->status }}">
                                    {{ ucfirst($r->status) }}
                                </span>
                            </div>
                            
                            <div class="history-meta">
                                <span>🗓 {{ $r->imported_at->format('d M Y H:i') }}</span>
                                <span class="dot-sep">•</span>
                                <span>{{ number_format($r->total_baris) }} baris</span>
                            </div>

                            <div class="history-stats">
                                <span class="stat-success">+{{ $r->berhasil_diimport }} baru</span>
                                @if($r->diperbarui > 0)
                                    <span class="stat-update">↺{{ $r->diperbarui }} diperbarui</span>
                                @endif
                            </div>

                            @if($r->keterangan)
                                <div class="history-error">
                                    {{ Str::limit($r->keterangan, 200) }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="card-footer">
                <a href="{{ route('wilayah-kerja.index') }}" class="btn-action btn-outline w-100" style="justify-content:center; background:#f8fafc;">
                    Lanjut: Assign Wilayah Kerja PCL &rarr;
                </a>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    /* VARIABLES */
    :root {
        --primary: #4f46e5;
        --primary-hover: #4338ca;
        --primary-light: #e0e7ff;
        --danger: #ef4444;
        --danger-light: #fee2e2;
        --warning: #f59e0b;
        --success: #10b981;
        --success-light: #d1fae5;
        --border-color: #e2e8f0;
        --bg-color: #f8fafc;
        --teks: #0f172a;
        --abu: #64748b;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    }

    /* LAYOUT GRIDS */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 24px;
        align-items: start;
    }

    /* BUTTON BACK */
    .btn-back {
        display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px;
        background: white; border: 1px solid var(--border-color); border-radius: 8px;
        font-size: 13px; font-weight: 600; color: var(--teks); text-decoration: none;
        transition: all 0.2s ease; box-shadow: var(--shadow-sm);
    }
    .btn-back:hover { background: var(--bg-color); transform: translateX(-3px); }

    /* CARDS */
    .modern-card {
        background: white; border-radius: 16px; border: 1px solid var(--border-color);
        box-shadow: var(--shadow-sm); overflow: hidden;
    }
    .modern-card .card-header {
        background: #fafafa; padding: 16px 24px; border-bottom: 1px solid var(--border-color);
        display: flex; align-items: center; gap: 12px;
    }
    .modern-card .card-body { padding: 24px; }
    .modern-card .card-footer { padding: 16px 24px; border-top: 1px solid var(--border-color); background: white; }
    
    .icon-wrapper {
        width: 36px; height: 36px; background: var(--primary-light); color: var(--primary);
        display: flex; align-items: center; justify-content: center;
        border-radius: 10px; font-size: 16px;
    }

    /* INFO BANNER */
    .info-banner {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border: 1px solid #bfdbfe; border-radius: 12px; padding: 20px;
        margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;
    }
    .info-label { font-size: 13px; font-weight: 600; color: #1e3a8a; }
    .info-value { font-size: 32px; font-weight: 800; font-family: 'DM Mono', monospace; color: #1e40af; line-height: 1.2; margin: 4px 0; }
    .info-value .unit { font-size: 16px; font-weight: 600; font-family: 'Plus Jakarta Sans', sans-serif; }
    .info-range { font-size: 13px; color: #3b82f6; font-family: 'DM Mono', monospace; font-weight: 600; background: white; padding: 4px 10px; border-radius: 6px; display: inline-block; }
    .info-icon { font-size: 48px; opacity: 0.8; }

    /* FORM & DRAG DROP AREA */
    .form-label { display: block; font-size: 14px; font-weight: 600; color: var(--teks); margin-bottom: 8px; }
    .req { color: var(--danger); }
    
    .file-drop-area {
        position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center;
        padding: 32px 20px; border: 2px dashed #cbd5e1; border-radius: 12px;
        background: #f8fafc; transition: all 0.2s ease; cursor: pointer; text-align: center;
    }
    .file-drop-area:hover { border-color: var(--primary); background: var(--primary-light); }
    .file-input { position: absolute; left: 0; top: 0; height: 100%; width: 100%; cursor: pointer; opacity: 0; }
    .file-icon { font-size: 32px; margin-bottom: 12px; }
    .file-msg { font-size: 14px; font-weight: 600; color: var(--teks); margin-bottom: 4px; }
    .file-limit { font-size: 12px; color: var(--abu); }
    .file-drop-area.has-file { border-style: solid; border-color: var(--success); background: var(--success-light); }

    /* HELPER BOX */
    .helper-box { background: var(--bg-color); border: 1px solid var(--border-color); border-radius: 12px; padding: 16px; margin-bottom: 24px; }
    .helper-title { font-size: 13px; display: block; margin-bottom: 10px; color: var(--teks); }
    .tag-list { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
    .col-tag { background: white; border: 1px solid #cbd5e1; color: var(--abu); padding: 4px 10px; border-radius: 6px; font-size: 12px; font-family: 'DM Mono', monospace; font-weight: 600; }
    .helper-warning { font-size: 12px; color: #92400e; background: #fef3c7; padding: 8px 12px; border-radius: 6px; display: flex; gap: 6px; align-items: center; }
    .helper-warning code { background: rgba(255,255,255,0.5); padding: 2px 6px; border-radius: 4px; font-family: 'DM Mono', monospace; font-weight: 600; }

    /* BUTTONS */
    .w-100 { width: 100%; }
    .btn-action {
        padding: 14px 20px; font-size: 14px; font-weight: 700;
        border-radius: 10px; cursor: pointer; transition: all 0.2s ease;
        display: inline-flex; align-items: center; justify-content: center; gap: 8px; border: none; text-decoration: none;
    }
    .btn-primary { background: var(--primary); color: white; box-shadow: 0 4px 12px rgba(79,70,229,0.2); }
    .btn-primary:hover:not(:disabled) { background: var(--primary-hover); transform: translateY(-2px); }
    .btn-primary:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
    .btn-outline { background: white; border: 1px solid var(--border-color); color: var(--teks); }
    .btn-outline:hover { background: var(--bg-color); border-color: #cbd5e1; }

    /* HISTORY LIST */
    .history-list { display: flex; flex-direction: column; }
    .empty-state { text-align: center; padding: 40px 20px; color: var(--abu); font-size: 14px; }
    .history-item { padding: 16px 24px; border-bottom: 1px solid var(--border-color); transition: background 0.2s; }
    .history-item:hover { background: var(--bg-color); }
    .history-item:last-child { border-bottom: none; }
    
    .history-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 6px; }
    .file-name { font-weight: 700; font-size: 14px; color: var(--teks); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    
    .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; }
    .status-sukses { background: #d1fae5; color: #065f46; }
    .status-sebagian { background: #fef3c7; color: #92400e; }
    .status-gagal, .status-belum { background: #fee2e2; color: #991b1b; }
    
    .history-meta { font-size: 12px; color: var(--abu); display: flex; align-items: center; gap: 8px; margin-bottom: 8px; }
    .dot-sep { color: #cbd5e1; }
    
    .history-stats { display: flex; gap: 12px; font-size: 12px; font-weight: 600; }
    .stat-success { color: #059669; }
    .stat-update { color: #2563eb; }
    
    .history-error { margin-top: 10px; font-size: 12px; color: #b91c1c; background: #fef2f2; border: 1px solid #fecaca; padding: 8px 12px; border-radius: 6px; font-family: 'DM Mono', monospace; line-height: 1.4; }

    /* RESPONSIVE */
    @media (max-width: 992px) {
        .dashboard-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@push('scripts')
<script>
    const fileInput = document.getElementById('inputFile');
    const dropArea = document.querySelector('.file-drop-area');
    const fileMsg = document.querySelector('.file-msg');
    const btnUpload = document.getElementById('btnUpload');

    // Handle File Selection Styling
    fileInput.addEventListener('change', function() {
        const nama = this.files[0]?.name ?? '';
        if (nama) {
            dropArea.classList.add('has-file');
            fileMsg.innerHTML = `<span style="color:var(--success);">Terpilih:</span> ${nama}`;
            btnUpload.innerHTML = `📤 Upload "${nama}"`;
        } else {
            dropArea.classList.remove('has-file');
            fileMsg.innerHTML = `Klik untuk memilih file (.xlsx, .xls, .csv)`;
            btnUpload.innerHTML = `📤 Upload & Import Data`;
        }
    });

    // Handle form submit state
    document.querySelector('form').addEventListener('submit', function() {
        btnUpload.innerHTML = '⏳ Sedang mengimport, mohon tunggu...';
        btnUpload.style.opacity = '0.8';
        btnUpload.style.cursor = 'wait';
        
        // Disable button slightly after form submission triggers to ensure payload sends
        setTimeout(() => {
            btnUpload.disabled = true;
        }, 10);
    });
</script>
@endpush
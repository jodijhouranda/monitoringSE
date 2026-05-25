<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih PJ Kuda — Monitoring SE2026</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@500&display=swap" rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --biru-primary: #4f46e5;
            --biru-hover: #4338ca;
            --biru-light: #e0e7ff;
            --hijau-grad: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --biru-grad: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            --bg-body: #f8fafc;
            --card-bg: rgba(255, 255, 255, 0.95);
            --border: #e2e8f0;
            --abu: #64748b;
            --teks: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-body);
            background-image:
                radial-gradient(at 0% 0%, hsla(253, 16%, 7%, 0.03) 0, transparent 50%),
                radial-gradient(at 50% 0%, hsla(225, 39%, 30%, 0.03) 0, transparent 50%),
                radial-gradient(at 100% 0%, hsla(339, 49%, 30%, 0.03) 0, transparent 50%);
            min-height: 100vh;
            color: var(--teks);
            padding: 40px 16px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            width: 100%;
        }

        /* HEADER SECTION */
        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-badge {
            background: var(--biru-light);
            color: var(--biru-primary);
            font-family: 'DM Mono', monospace;
            font-size: 13px;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 16px;
            letter-spacing: 1px;
        }

        .header h1 {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -1px;
            background: var(--biru-grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 12px;
        }

        .header p {
            color: var(--abu);
            font-size: 15px;
        }

        /* BENTO CARD WRAPPER */
        .section-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.03);
            margin-bottom: 28px;
            backdrop-filter: blur(10px);
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* TABLE TIM / LEADERBOARD */
        .tabel-wrap {
            overflow-x: auto;
            border-radius: 16px;
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 550px;
        }

        th {
            background: #f1f5f9;
            color: var(--abu);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 16px;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 16px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .progress-wrap {
            background: #e2e8f0;
            border-radius: 99px;
            height: 10px;
            width: 100%;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: var(--biru-grad);
            border-radius: 99px;
            transition: width 0.5s ease-in-out;
        }

        .progress-bar.hijau {
            background: var(--hijau-grad);
        }

        .persen-badge {
            font-family: 'DM Mono', monospace;
            font-weight: 700;
            background: var(--biru-light);
            color: var(--biru-primary);
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 12px;
        }

        .badge-anda {
            background: #fef3c7;
            color: #d97706;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            margin-left: 6px;
        }

        /* SEARCH BAR */
        .search-wrap {
            position: relative;
            margin-bottom: 24px;
        }

        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--abu);
            font-size: 18px;
        }

        #cariPj {
            width: 100%;
            padding: 16px 20px 16px 52px;
            border: 2px solid var(--border);
            border-radius: 16px;
            font-size: 15px;
            font-family: inherit;
            background: white;
            outline: none;
            transition: all 0.2s ease;
        }

        #cariPj:focus {
            border-color: var(--biru-primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* PROFILE GRID */
        .total-info {
            font-size: 14px;
            color: var(--abu);
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nama-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 16px;
        }

        .nama-card {
            background: white;
            border: 2px solid transparent;
            border-radius: 18px;
            padding: 18px;
            text-decoration: none;
            color: var(--teks);
            display: flex;
            /* Didefinisikan di CSS tapi bisa ditimpa JS */
            align-items: center;
            gap: 14px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px -3px rgba(0, 0, 0, 0.02), 0 0 0 1px var(--border);
        }

        .nama-card:hover {
            border-color: var(--biru-primary);
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -6px rgba(79, 70, 229, 0.15);
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--biru-light);
            color: var(--biru-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
            flex-shrink: 0;
            transition: all 0.25s ease;
        }

        .nama-card:hover .avatar {
            background: var(--biru-primary);
            color: white;
            transform: scale(1.05) rotate(-4deg);
        }

        .nama-card .nama {
            font-weight: 700;
            font-size: 14px;
            line-height: 1.3;
        }

        .nama-card .sub {
            font-size: 12px;
            color: var(--abu);
            margin-top: 3px;
        }

        .kosong {
            grid-column: 1/-1;
            text-align: center;
            color: var(--abu);
            padding: 32px;
            background: #f8fafc;
            border-radius: 16px;
            border: 1px dashed var(--border);
        }

        /* RIWAYAT PENGAWASAN */
        .riwayat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
        }

        .riwayat-item-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px -2px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
        }

        .riwayat-item-card:hover {
            border-color: var(--biru-light);
            box-shadow: 0 4px 12px -2px rgba(79, 70, 229, 0.1);
            transform: translateY(-2px);
        }

        .riwayat-top {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .badge-tanggal,
        .badge-ruta,
        .badge-pjkuda {
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 8px;
        }

        .badge-tanggal {
            background: #f1f5f9;
            color: var(--abu);
        }

        .badge-ruta {
            background: #e0f2fe;
            color: #0284c7;
        }

        .badge-pjkuda {
            background: #fce7f3;
            color: #db2777;
            margin-left: auto;
        }

        .riwayat-sls {
            font-weight: 700;
            font-size: 14px;
            color: var(--teks);
            line-height: 1.4;
            margin-bottom: 8px;
            flex-grow: 1;
        }

        .riwayat-catatan {
            font-size: 13px;
            color: var(--abu);
            font-style: italic;
            padding-top: 10px;
            margin-top: auto;
            border-top: 1px dashed var(--border);
        }

        /* RESPONSIVE */
        @media (max-width: 640px) {
            .header h1 {
                font-size: 26px;
            }

            .section-card {
                padding: 20px;
                border-radius: 20px;
            }

            td,
            th {
                padding: 12px;
                font-size: 13px;
            }

            .nama-grid,
            .riwayat-grid {
                grid-template-columns: 1fr;
            }

            .badge-pjkuda {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <div class="logo-badge">MONITORING SE2026</div>
            <h1>Sistem Monitoring & Pengawasan</h1>
            <p>Sensus Ekonomi 2026 — Pantau progress tim dan pilih profil Anda untuk melanjutkan</p>
        </div>

        {{-- SELEKSI PROFIL PJ KUDA --}}
        <div class="section-card">
            <h2 class="section-title">👋 Selamat Datang, Pilih Nama Anda</h2>

            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" id="cariPj" placeholder="Ketik nama Anda untuk mencari..." autocomplete="off">
            </div>

            <div class="total-info">
                <span>Daftar Penanggung Jawab Lapangan</span>
                <span>Menampilkan <strong id="jmlTampil" style="color:var(--teks)">0</strong>/{{ $pjKudas->count() }}</span>
            </div>

            <div class="nama-grid" id="namaGrid">
                {{-- State saat belum ada input pencarian --}}
                <div id="pesanAwal" class="kosong">
                    Ketik nama Anda di kolom pencarian untuk menampilkan akun...
                </div>

                {{-- State saat nama tidak ditemukan --}}
                <div id="pesanTidakKetemu" class="kosong" style="display: none;">
                    Tidak ada nama yang cocok dengan pencarian Anda.
                </div>

                {{-- Tambahkan style="display: none;" secara default --}}
                @forelse($pjKudas as $pj)
                <a href="{{ route('pj-kuda.masuk', $pj) }}" class="nama-card" data-nama="{{ strtolower($pj->nama) }}" style="display: none;">
                    <div class="avatar">{{ strtoupper(substr($pj->nama, 0, 1)) }}</div>
                    <div>
                        <div class="nama">{{ $pj->nama }}</div>
                        <div class="sub">PJ Kuda Area</div>
                    </div>
                </a>
                @empty
                <div class="kosong" style="display: none;" id="pesanKosongData">Belum ada data PJ Kuda tersedia di database.</div>
                @endforelse
            </div>
        </div>

        {{-- PROGRESS SEMUA PJ KUDA (LEADERBOARD TIM) --}}
        <div class="section-card">
            <h2 class="section-title">🏆 Progress Pengawasan Semua PJ Kuda</h2>
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>PJ Kuda</th>
                            <th>Total SLS</th>
                            <th>SLS Selesai</th>
                            <th>Progress SLS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semuaPjKudaCalculated as $spk)
                        <tr>
                            <td>
                                <span style="font-weight:700;">{{ $spk['nama'] }}</span>
                                @if(session('pj_kuda_nama') === $spk['nama'])
                                <span class="badge-anda">Anda</span>
                                @endif
                            </td>
                            <td style="font-family:'DM Mono',monospace; color: var(--abu)">{{ $spk['sls_total'] }} SLS</td>
                            <td style="font-family:'DM Mono',monospace; font-weight: 600;">{{ $spk['sls_selesai'] }} SLS</td>
                            <td style="min-width:160px;">
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div class="progress-wrap" style="flex:1;">
                                        <div class="progress-bar {{ $spk['persen'] >= 100 ? 'hijau' : '' }}"
                                            style="width:{{ min($spk['persen'], 100) }}%"></div>
                                    </div>
                                    <span class="persen-badge">{{ $spk['persen'] }}%</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- AKTIVITAS PENGAWASAN TERBARU --}}
        <div class="section-card">
            <h2 class="section-title">⏱️ Aktivitas Pengawasan Terbaru</h2>

            @if($riwayat_terbaru->isNotEmpty())
            <div class="riwayat-grid">
                @foreach($riwayat_terbaru as $r)
                <div class="riwayat-item-card">
                    <div class="riwayat-top">
                        <span class="badge-tanggal">📅 {{ \Carbon\Carbon::parse($r->tanggal_pengawasan)->format('d M Y') }}</span>
                        <span class="badge-ruta">🏠 {{ $r->jumlah_ruta_diawasi }} ruta</span>
                        @if($r->pjKuda)
                        <span class="badge-pjkuda">👤 {{ explode(' ', trim($r->pjKuda->nama))[0] }}</span>
                        @endif
                    </div>
                    <div class="riwayat-sls">
                        {{ $r->wilayah?->nmsls ?? $r->wilayah?->nmsubsls ?? '-' }}
                        @if($r->wilayah?->nmdesa)
                        <span style="font-weight:400; color:var(--abu)"> — {{ $r->wilayah->nmdesa }}</span>
                        @endif
                    </div>

                    @if($r->temuan_lapangan)
                    <div class="riwayat-catatan">
                        "{{ \Illuminate\Support\Str::limit($r->temuan_lapangan, 70) }}"
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <div class="kosong">Belum ada catatan aktivitas pengawasan terbaru di lapangan.</div>
            @endif
        </div>
    </div>

    <script>
        const input = document.getElementById('cariPj');
        const cards = document.querySelectorAll('.nama-card');
        const jmlEl = document.getElementById('jmlTampil');
        const pesanAwal = document.getElementById('pesanAwal');
        const pesanTidakKetemu = document.getElementById('pesanTidakKetemu');
        const pesanKosongData = document.getElementById('pesanKosongData'); // antisipasi jika data dari DB memang kosong

        // Jika database memang kosong dari awal
        if (pesanKosongData) {
            pesanAwal.style.display = 'none';
            pesanKosongData.style.display = 'block';
            input.disabled = true;
            input.placeholder = "Tidak ada data yang bisa dicari.";
        }

        input.addEventListener('input', () => {
            const q = input.value.toLowerCase().trim();
            let tampil = 0;

            // Logika ketika input dikosongkan
            if (q === '') {
                cards.forEach(c => c.style.display = 'none');
                pesanAwal.style.display = 'block';
                pesanTidakKetemu.style.display = 'none';
                jmlEl.textContent = '0';
                return;
            }

            // Sembunyikan pesan awal karena user mulai mengetik
            pesanAwal.style.display = 'none';

            // Filter kecocokan
            cards.forEach(c => {
                const match = c.dataset.nama.includes(q);
                c.style.display = match ? 'flex' : 'none'; // pakai 'flex' untuk mempertahankan alignment card
                if (match) tampil++;
            });

            // Tampilkan pesan "Tidak Ketemu" jika jumlah yang cocok = 0
            pesanTidakKetemu.style.display = (tampil === 0) ? 'block' : 'none';

            // Update counter angka
            jmlEl.textContent = tampil;
        });
    </script>
</body>

</html>
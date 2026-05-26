<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih PJ Kuda — Monitoring SE2026</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            font-family: 'Outfit', sans-serif;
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
            font-family: 'JetBrains Mono', monospace;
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
            font-family: 'JetBrains Mono', monospace;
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

        .btn-google {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: white;
            color: #3c4043;
            font-size: 16px;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 99px;
            text-decoration: none;
            border: 1px solid #dadce0;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(60,64,67,0.1);
        }

        .btn-google:hover {
            background: #f8f9fa;
            box-shadow: 0 4px 12px rgba(60,64,67,0.15);
            transform: translateY(-2px);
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
        <div class="section-card" style="text-align: center; padding: 48px 24px;">
            <h2 class="section-title" style="justify-content: center; font-size: 24px; margin-bottom: 12px;">👋 Selamat Datang!</h2>
            <p style="color: var(--abu); margin-bottom: 32px;">Silakan masuk menggunakan akun Google Anda untuk mengakses Dashboard Pengawasan.</p>
            
            <a href="{{ route('google.login') }}" class="btn-google">
                <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Masuk dengan Akun Google
            </a>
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
                                @if(Auth::check() && Auth::user()->nama === $spk['nama'])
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
        // No search script needed anymore since login is handled via Google OAuth
    </script>
</body>

</html>
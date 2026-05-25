<?php

namespace App\Http\Controllers;

use App\Models\PjKuda;
use App\Models\KarkenPengawasan;
use App\Models\WilayahKerjaPcl;
use App\Models\DataSensus;
use Illuminate\Http\Request;

class PjKudaController extends Controller
{
    // Halaman utama: tampil semua nama PJ Kuda beserta progress & riwayat
    public function index()
    {
        // 1. Ambil data PJ Kuda (Eager load relasi PML dan PCL agar lebih ringan/mencegah N+1 query)
        $pjKudas = PjKuda::with('pmls.pcls')->orderBy('nama')->get();

        // 2. Logika Perhitungan Progress (Leaderboard)
        $semuaPjKudaCalculated = [];
        foreach($pjKudas as $pk) {
            $slsTotal = 0;
            $slsSelesai = 0;

            foreach ($pk->pmls as $pml) {
                foreach ($pml->pcls as $pcl) {
                    $wilayahs = WilayahKerjaPcl::wilayahMilikPcl($pcl->id);
                    if ($wilayahs->isEmpty()) continue;

                    $dsMap = DataSensus::where('pcl_id', $pcl->id)
                        ->whereIn('wilayah_id', $wilayahs->pluck('id'))
                        ->get()
                        ->keyBy('wilayah_id');

                    foreach ($wilayahs as $w) {
                        $slsTotal++;
                        $ds = $dsMap->get($w->id);
                        if ($ds && $ds->sls_selesai_didata === 'Sudah') {
                            $slsSelesai++;
                        }
                    }
                }
            }

            $semuaPjKudaCalculated[] = [
                'nama' => $pk->nama,
                'sls_total' => $slsTotal,
                'sls_selesai' => $slsSelesai,
                'persen' => $slsTotal > 0 ? round(($slsSelesai / $slsTotal) * 100, 1) : 0
            ];
        }

        // Urutkan array dari progress tertinggi ke terendah
        usort($semuaPjKudaCalculated, function($a, $b) {
            return $b['persen'] <=> $a['persen'];
        });

        // 3. Mengambil Data Riwayat Pengawasan Terbaru (Max 6)
        $riwayat_terbaru = KarkenPengawasan::with(['wilayah', 'pjKuda'])
            ->orderByDesc('tanggal_pengawasan')
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        // 4. Kirim semua data ke view
        return view('pj-kuda.index', compact('pjKudas', 'semuaPjKudaCalculated', 'riwayat_terbaru'));
    }

    // PJ Kuda klik namanya → simpan ke session → redirect dashboard
    public function masuk(PjKuda $pjKuda)
    {
        session(['pj_kuda_id' => $pjKuda->id, 'pj_kuda_nama' => $pjKuda->nama]);
        return redirect()->route('dashboard');
    }

    // Keluar / ganti PJ Kuda
    public function keluar()
    {
        session()->forget(['pj_kuda_id', 'pj_kuda_nama']);
        return redirect()->route('home');
    }
}
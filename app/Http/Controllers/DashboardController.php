<?php

namespace App\Http\Controllers;

use App\Models\PjKuda;
use App\Models\DataSensus;
use App\Models\WilayahKerjaPcl;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $pjKudaId = session('pj_kuda_id');
        if (!$pjKudaId) return redirect()->route('home');

        // Tidak pakai with('wilayahs') karena bukan relasi Eloquent
        $pjKuda = PjKuda::with('pmls.pcls.wilayahKerjas')->findOrFail($pjKudaId);

        $totalSls        = 0;
        $totalSelesai    = 0;
        $totalTarget     = 0;
        $totalDiperiksa  = 0;
        $totalSlsSelesai = 0; // VARIABEL BARU UNTUK DASHBOARD SLS

        foreach ($pjKuda->pmls as $pml) {
            foreach ($pml->pcls as $pcl) {
                $wilayahs = WilayahKerjaPcl::wilayahMilikPcl($pcl->id);

                if ($wilayahs->isEmpty()) continue;

                $dsMap = DataSensus::where('pcl_id', $pcl->id)
                    ->whereIn('wilayah_id', $wilayahs->pluck('id'))
                    ->get()
                    ->keyBy('wilayah_id');

                foreach ($wilayahs as $w) {
                    $totalSls++;
                    $totalTarget += $w->jumlah_target;
                    $ds = $dsMap->get($w->id);
                    if ($ds) {
                        $totalSelesai += $ds->jumlah_selesai;
                        if ($ds->sudah_diperiksa_pj_kuda === 'Sudah') {
                            $totalDiperiksa++;
                        }
                        // HITUNG SLS SELESAI MURNI
                        if ($ds->sls_selesai_didata === 'Sudah') {
                            $totalSlsSelesai++;
                        }
                    }
                }
            }
        }

        // Dashboard global semua PJ Kuda
        $semuaPjKuda = PjKuda::with('pmls.pcls')->get()->map(function ($pk) {
            $target     = 0;
            $selesai    = 0;
            $slsTotal   = 0;
            $slsSelesai = 0; // VARIABEL BARU UNTUK TABEL SLS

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
                        $target  += $w->jumlah_target;
                        
                        $ds = $dsMap->get($w->id);
                        if ($ds) {
                            $selesai += $ds->jumlah_selesai;
                            // HITUNG SLS SELESAI MURNI
                            if ($ds->sls_selesai_didata === 'Sudah') {
                                $slsSelesai++;
                            }
                        }
                    }
                }
            }

            return [
                'nama'        => $pk->nama,
                'target'      => $target,
                'selesai'     => $selesai,
                'sls_total'   => $slsTotal,
                'sls_selesai' => $slsSelesai, // DIKIRIM KE BLADE
                'persen'      => $slsTotal > 0 ? round(($slsSelesai / $slsTotal) * 100, 1) : 0, // PERSENTASE BERDASARKAN SLS
            ];
        });

        // Lempar variabel $totalSlsSelesai ke view juga
        return view('dashboard', compact(
            'pjKuda', 'totalSls', 'totalSelesai',
            'totalTarget', 'totalDiperiksa', 'semuaPjKuda', 'totalSlsSelesai'
        ));
    }
}
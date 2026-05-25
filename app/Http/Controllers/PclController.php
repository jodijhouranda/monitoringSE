<?php

namespace App\Http\Controllers;

use App\Models\PjKuda;
use App\Models\Pml;
use App\Models\Pcl;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use App\Models\WilayahKerjaPcl;

class PclController extends Controller
{
    public function index(Pml $pml)
    {
        $pjKudaId = session('pj_kuda_id');
        if (!$pjKudaId || $pml->pj_kuda_id != $pjKudaId) {
            return redirect()->route('home');
        }

        $pcls = Pcl::where('pml_id', $pml->id)
            ->orderBy('nama')
            ->get();

        foreach ($pcls as $pcl) {
            $wilayahs = WilayahKerjaPcl::wilayahMilikPcl($pcl->id);

            $dataSensusMap = \App\Models\DataSensus::where('pcl_id', $pcl->id)
                ->whereIn('wilayah_id', $wilayahs->pluck('id'))
                ->get()
                ->keyBy('wilayah_id');

            // Hitung manual di dalam Controller
            $slsSelesai = 0;
            $diperiksa = 0;

            foreach ($wilayahs as $w) {
                $ds = $dataSensusMap->get($w->id);
                if ($ds?->sls_selesai_didata === 'Sudah') {
                    $slsSelesai++;
                }
                if ($ds?->sudah_diperiksa_pj_kuda === 'Sudah') {
                    $diperiksa++;
                }
            }

            // Simpan hasil ke properti dinamis model
            $pcl->sls_count = $wilayahs->count();
            $pcl->sls_selesai = $slsSelesai;
            $pcl->diperiksa = $diperiksa;
            $pcl->persen = $pcl->sls_count > 0 ? round(($slsSelesai / $pcl->sls_count) * 100, 1) : 0;
        }

        return view('pcl.index', compact('pml', 'pcls'));
    }

    public function show(Pml $pml, Pcl $pcl)
    {
        $pjKudaId = session('pj_kuda_id');
        if (!$pjKudaId || $pml->pj_kuda_id != $pjKudaId) {
            return redirect()->route('home');
        }

        $wilayahs = WilayahKerjaPcl::wilayahMilikPcl($pcl->id);

        $dataSensusMap = $pcl->dataSensus()
            ->whereIn('wilayah_id', $wilayahs->pluck('id'))
            ->get()
            ->keyBy('wilayah_id');

        $wilayahs->each(function ($w) use ($dataSensusMap) {
            $w->dataSensusAktif = $dataSensusMap->get($w->id);
        });

        return view('pcl.show', compact('pml', 'pcl', 'wilayahs'));
    }
}
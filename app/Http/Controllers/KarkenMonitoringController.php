<?php

namespace App\Http\Controllers;

use App\Models\DataSensus;
use App\Models\WilayahKerjaPcl;
use App\Models\Pcl;
use App\Models\Pml;
use Illuminate\Http\Request;

class KarkenMonitoringController extends Controller
{
    public function index(Pml $pml, Pcl $pcl)
    {
        $pjKudaId = session('pj_kuda_id');
        if (!$pjKudaId || $pml->pj_kuda_id != $pjKudaId) {
            return redirect()->route('home');
        }

        // Ambil wilayah PCL ini dari semua rentang
        $wilayahs = WilayahKerjaPcl::wilayahMilikPcl($pcl->id);

        $dataSensusMap = $pcl->dataSensus()
            ->whereIn('wilayah_id', $wilayahs->pluck('id'))
            ->get()
            ->keyBy('wilayah_id');

        $wilayahs->each(function ($w) use ($dataSensusMap) {
            $w->dataSensusAktif = $dataSensusMap->get($w->id);
        });

        return view('karken.monitoring', compact('pml', 'pcl', 'wilayahs'));
    }

    public function update(Request $request, Pml $pml, Pcl $pcl)
    {
        $pjKudaId = session('pj_kuda_id');
        if (!$pjKudaId || $pml->pj_kuda_id != $pjKudaId) {
            return redirect()->route('home');
        }

        $request->validate([
            'data'                           => 'required|array',
            'data.*.wilayah_id'              => 'required|exists:wilayah,id',
            'data.*.jumlah_selesai'          => 'nullable|integer|min:0',
            'data.*.jumlah_usaha_luar_bku'   => 'nullable|integer|min:0',
            'data.*.sls_selesai_didata'      => 'nullable|in:Sudah,Belum',
            'data.*.sudah_diperiksa_pj_kuda' => 'nullable|in:Sudah,Belum',
        ]);

        foreach ($request->data as $item) {
            DataSensus::updateOrCreate(
                ['pcl_id' => $pcl->id, 'wilayah_id' => $item['wilayah_id']],
                [
                    'jumlah_selesai'          => $item['jumlah_selesai'] ?? 0,
                    'sls_selesai_didata'      => $item['sls_selesai_didata'] ?? 'Belum',
                    'jumlah_usaha_luar_bku'   => $item['jumlah_usaha_luar_bku'] ?? 0,
                    'sudah_diperiksa_pj_kuda' => $item['sudah_diperiksa_pj_kuda'] ?? 'Belum',
                ]
            );
        }

        return back()->with('sukses', 'Data monitoring berhasil disimpan.');
    }
}

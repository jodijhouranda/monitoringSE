<?php

namespace App\Http\Controllers;

use App\Models\PjKuda;
use App\Models\Pml;
use App\Models\Pcl;
use App\Models\WilayahKerjaPcl;
use Illuminate\Http\Request;

class PmlController extends Controller
{
    public function index()
    {
        $pjKudaId = session('pj_kuda_id');
        if (!$pjKudaId) return redirect()->route('home');

        $pjKuda = PjKuda::findOrFail($pjKudaId);
        
        // Ambil data PML dan hitung total PCL & SLS murni langsung di sini
        $pmls = Pml::where('pj_kuda_id', $pjKudaId)
            ->with('pcls')
            ->orderBy('nama')
            ->get()
            ->each(function ($pml) {
                $pmlSls = 0;
                foreach ($pml->pcls as $pcl) {
                    $pmlSls += WilayahKerjaPcl::wilayahMilikPcl($pcl->id)->count();
                }
                
                // Simpan hasil hitungan ke dalam atribut dinamis model
                $pml->total_pcl = $pml->pcls->count();
                $pml->total_sls = $pmlSls;
            });

        return view('pml.index', compact('pjKuda', 'pmls'));
    }
}
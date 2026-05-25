<?php

namespace App\Http\Controllers;

use App\Models\KarkenPengawasan;
use App\Models\Wilayah;
use App\Models\PjKuda;
Use App\Models\WilayahKerjaPcl;
use App\Models\Pml;
use App\Models\Pcl;
use Illuminate\Http\Request;

class KarkenPengawasanController extends Controller
{
    // Form tambah pengawasan
    public function create()
    {
        $pjKudaId = session('pj_kuda_id');
        if (!$pjKudaId) return redirect()->route('home');

        // 1. Ambil semua ID PCL yang berada di bawah PJ Kuda ini (melalui PML)
        $pclIds = Pcl::whereIn('pml_id', function ($query) use ($pjKudaId) {
            $query->select('id')->from('pml')->where('pj_kuda_id', $pjKudaId);
        })->pluck('id');

        // 2. Ambil semua rentang wilayah kerja (dari - sampai) milik PCL-PCL tersebut
        $rentangs = WilayahKerjaPcl::whereIn('pcl_id', $pclIds)->get(['region_dari', 'region_sampai']);

        // 3. Ambil data unik Wilayah yang masuk ke dalam rentang-rentang tersebut
        if ($rentangs->isEmpty()) {
            $wilayahs = collect();
        } else {
            $wilayahs = Wilayah::where(function ($q) use ($rentangs) {
                foreach ($rentangs as $rentang) {
                    $q->orWhereBetween('region', [$rentang->region_dari, $rentang->region_sampai]);
                }
            })->orderBy('region')->get();
        }

        // 4. Riwayat pengawasan (Tetap aman karena relasi 'wilayah' ada di KarkenPengawasan)
        $riwayat = KarkenPengawasan::with('wilayah')
            ->where('pj_kuda_id', $pjKudaId)
            ->orderByDesc('tanggal_pengawasan')
            ->get();

        return view('karken.pengawasan', compact('wilayahs', 'riwayat'));
    }

    // Simpan data pengawasan
    public function store(Request $request)
    {
        $pjKudaId = session('pj_kuda_id');
        if (!$pjKudaId) return redirect()->route('home');

        $request->validate([
            'wilayah_id'          => 'required|exists:wilayah,id',
            'tanggal_pengawasan'  => 'required|date',
            'jumlah_ruta_diawasi' => 'required|integer|min:0',
            'temuan_lapangan'     => 'nullable|string',
            'foto_dokumentasi'    => 'nullable|image|max:5120', // max 5MB
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_dokumentasi')) {
            $fotoPath = $request->file('foto_dokumentasi')
                ->store('foto-pengawasan', 'public');
        }

        KarkenPengawasan::create([
            'pj_kuda_id'          => $pjKudaId,
            'wilayah_id'          => $request->wilayah_id,
            'tanggal_pengawasan'  => $request->tanggal_pengawasan,
            'jumlah_ruta_diawasi' => $request->jumlah_ruta_diawasi,
            'temuan_lapangan'     => $request->temuan_lapangan,
            'foto_dokumentasi'    => $fotoPath,
        ]);

        return back()->with('sukses', 'Data pengawasan berhasil disimpan.');
    }
}

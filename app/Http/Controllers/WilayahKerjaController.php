<?php

namespace App\Http\Controllers;

use App\Models\WilayahKerjaPcl;
use App\Models\Wilayah;
use App\Models\Pcl;
use App\Models\Pml;
use App\Models\PjKuda;
use App\Models\DataSensus;
use Illuminate\Http\Request; 

class WilayahKerjaController extends Controller
{
    // Halaman utama assign wilayah kerja
    // Tampil semua PJ Kuda → PML → PCL beserta rentang yang sudah di-assign
    public function index()
    {
        $pjKudas      = PjKuda::with(['pmls.pcls.wilayahKerjas'])->orderBy('nama')->get();
        $totalWilayah = Wilayah::count();
        $regionMin    = Wilayah::min('region');
        $regionMax    = Wilayah::max('region');

        return view('wilayah-kerja.index', compact('pjKudas', 'totalWilayah', 'regionMin', 'regionMax'));
    }

    // AJAX: preview wilayah dalam rentang sebelum disimpan
    public function preview(Request $request)
    {
        $request->validate([
            'region_dari'   => 'required|string',
            'region_sampai' => 'required|string',
        ]);

        $dari    = $request->region_dari;
        $sampai  = $request->region_sampai;

        if ($dari > $sampai) {
            return response()->json(['error' => 'Region dari tidak boleh lebih besar dari region sampai.'], 422);
        }

        $wilayahs = Wilayah::whereBetween('region', [$dari, $sampai])
            ->orderBy('region')
            ->get(['region', 'nmsls', 'nmsubsls', 'nmdesa', 'nmkec', 'nmkab']);

        return response()->json([
            'jumlah'   => $wilayahs->count(),
            'wilayahs' => $wilayahs->take(10), // tampilkan 10 baris pertama sebagai sampel
            'ada_lagi' => $wilayahs->count() > 10,
        ]);
    }

    // Simpan rentang wilayah kerja untuk PCL
    public function store(Request $request)
    {
        $request->validate([
            'pcl_id'        => 'required|exists:pcl,id',
            'region_dari'   => 'required|string|max:20',
            'region_sampai' => 'required|string|max:20',
            'keterangan'    => 'nullable|string|max:255',
        ]);

        $dari   = $request->region_dari;
        $sampai = $request->region_sampai;

        if ($dari > $sampai) {
            return back()->with('error', 'Region dari tidak boleh lebih besar dari region sampai.');
        }

        // Cek apakah wilayah dalam rentang ini ada di database
        $jumlah = Wilayah::whereBetween('region', [$dari, $sampai])->count();
        if ($jumlah === 0) {
            return back()->with('error', 'Tidak ada wilayah dalam rentang region tersebut. Pastikan data sudah diimport.');
        }

        WilayahKerjaPcl::create([
            'pcl_id'        => $request->pcl_id,
            'region_dari'   => $dari,
            'region_sampai' => $sampai,
            'keterangan'    => $request->keterangan,
        ]);

        // Otomatis buat data_sensus untuk semua wilayah dalam rentang ini
        $wilayahs = Wilayah::whereBetween('region', [$dari, $sampai])->get();
        foreach ($wilayahs as $w) {
            DataSensus::firstOrCreate(
                ['pcl_id' => $request->pcl_id, 'wilayah_id' => $w->id],
                [
                    'jumlah_selesai'          => 0,
                    'sls_selesai_didata'      => 'Belum',
                    'jumlah_usaha_luar_bku'   => 0,
                    'sudah_diperiksa_pj_kuda' => 'Belum',
                ]
            );
        }

        return back()->with('sukses', "Rentang berhasil disimpan. {$jumlah} SLS otomatis terdaftar sebagai wilayah kerja {$request->pcl_id}.");
    }

    // Hapus satu rentang wilayah kerja
    public function destroy(WilayahKerjaPcl $wilayahKerja)
    {
        $pcl    = $wilayahKerja->pcl;
        $jumlah = Wilayah::whereBetween('region', [
            $wilayahKerja->region_dari,
            $wilayahKerja->region_sampai,
        ])->count();

        $wilayahKerja->delete();

        // Hapus data_sensus yang wilayah-nya tidak lagi di-cover rentang manapun
        // (jika PCL punya rentang lain yang masih cover wilayah itu, jangan hapus)
        $sisaRentangs = WilayahKerjaPcl::where('pcl_id', $pcl->id)->get();
        $dataSensus   = DataSensus::where('pcl_id', $pcl->id)->with('wilayah')->get();

        foreach ($dataSensus as $ds) {
            $masihTercakup = false;
            foreach ($sisaRentangs as $r) {
                if ($ds->wilayah->region >= $r->region_dari && $ds->wilayah->region <= $r->region_sampai) {
                    $masihTercakup = true;
                    break;
                }
            }
            if (!$masihTercakup) $ds->delete();
        }

        return back()->with('sukses', "Rentang dihapus. {$jumlah} SLS dikeluarkan dari wilayah kerja {$pcl->nama}.");
    }

    // AJAX: cari region berdasarkan teks (untuk autocomplete input region)
    public function cariRegion(Request $request)
    {
        $q = $request->q ?? '';

        $results = Wilayah::where('region', 'like', "%{$q}%")
            ->orWhere('nmsls',   'like', "%{$q}%")
            ->orWhere('nmdesa',  'like', "%{$q}%")
            ->orWhere('nmkec',   'like', "%{$q}%")
            ->orderBy('region')
            ->limit(15)
            ->get(['region', 'nmsls', 'nmsubsls', 'nmdesa', 'nmkec', 'nmkab']);

        return response()->json($results);
    }
}

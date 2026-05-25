<?php

namespace App\Http\Controllers;

use App\Models\KarkenPemeriksaan;
use App\Models\Pml;
use App\Models\PjKuda;
use Illuminate\Http\Request;

class KarkenPemeriksaanController extends Controller
{
    // Daftar rincian kuesioner (label untuk view)
    public static function rincianList(): array
    {
        return [
            'blok1' => [
                'label' => 'Blok 1. SE2026',
                'items' => [
                    'r13g'    => ['rincian' => 'R13g', 'deskripsi' => 'KBLI — Kesesuaian Aktivitas Utama dengan Kode KBLI'],
                    'r13h'    => ['rincian' => 'R13h', 'deskripsi' => 'Kategori — Kesesuaian Kategori dengan Aktivitas Utama'],
                    'r16'     => ['rincian' => 'R16',  'deskripsi' => 'Ekonomi Digital — Kemungkinan usaha menggunakan internet'],
                    'r17'     => ['rincian' => 'R17',  'deskripsi' => 'Ekonomi Hijau — Probing usaha produsen ramah lingkungan atau menggunakan input ramah lingkungan'],
                    'r24'     => ['rincian' => 'R24',  'deskripsi' => 'Jumlah Pekerja — Pekerja berdasarkan jenis kelamin (R24c1) = Pekerja berdasarkan status (R24c2)'],
                    'r26_r30' => ['rincian' => 'R26 atau R30', 'deskripsi' => 'Pengeluaran — Kesesuaian isi tiap rincian'],
                    'r27_r31' => ['rincian' => 'R27 atau R31', 'deskripsi' => 'Pendapatan — Kesesuaian nilai pendapatan utama dan pendapatan lainnya / Pengeluaran < Pendapatan'],
                    'r28_r32' => ['rincian' => 'R28 atau R32', 'deskripsi' => 'Aset — Nilai aset dan luas tanah yang dikuasai'],
                ],
            ],
            'blok2' => [
                'label' => 'Blok 2. Sosial Ekonomi',
                'items' => [
                    'r1'  => ['rincian' => 'R1',  'deskripsi' => 'NIK dan KK'],
                    'r5'  => ['rincian' => 'R5',  'deskripsi' => 'Jumlah keluarga dalam satu rumah/bangunan tempat tinggal'],
                    'r9'  => ['rincian' => 'R9',  'deskripsi' => 'Luas lantai'],
                    'r19' => ['rincian' => 'R19', 'deskripsi' => 'Pengeluaran listrik sebulan'],
                    'r22' => ['rincian' => 'R22', 'deskripsi' => 'Kepemilikan aset bergerak'],
                    'r23' => ['rincian' => 'R23', 'deskripsi' => 'Kepemilikan aset tidak bergerak'],
                    'r35' => ['rincian' => 'R35', 'deskripsi' => 'Pendapatan tetap dan tidak tetap'],
                    'r36' => ['rincian' => 'R36', 'deskripsi' => 'Profesi pekerjaan utama'],
                ],
            ],
        ];
    }

    // Form kuesioner pemeriksaan
    public function create()
    {
        $pjKudaId = session('pj_kuda_id');
        if (!$pjKudaId) return redirect()->route('home');

        $pjKuda   = PjKuda::findOrFail($pjKudaId);
        $pmls     = Pml::where('pj_kuda_id', $pjKudaId)->get();
        $rincians = self::rincianList();

        $riwayat = KarkenPemeriksaan::with('pml')
            ->where('pj_kuda_id', $pjKudaId)
            ->orderByDesc('created_at')
            ->get();

        return view('karken.pemeriksaan', compact('pjKuda', 'pmls', 'rincians', 'riwayat'));
    }

    // Simpan kuesioner
    public function store(Request $request)
    {
        $pjKudaId = session('pj_kuda_id');
        if (!$pjKudaId) return redirect()->route('home');

        $request->validate([
            'pml_id' => 'required|exists:pml,id',
        ]);

        // Ambil semua field checklist dari request
        $data = ['pj_kuda_id' => $pjKudaId, 'pml_id' => $request->pml_id];

        $keys = [
            'r13g', 'r13h', 'r16', 'r17', 'r24',
            'r26_r30', 'r27_r31', 'r28_r32',
            'r1', 'r5', 'r9', 'r19', 'r22', 'r23', 'r35', 'r36',
        ];

        foreach ($keys as $key) {
            $data["{$key}_sesuai"]       = $request->boolean("{$key}_sesuai");
            $data["{$key}_tidak_sesuai"] = $request->boolean("{$key}_tidak_sesuai");
            $data["{$key}_catatan"]      = $request->input("{$key}_catatan");
        }

        // Update jika sudah ada untuk PML ini, atau buat baru
        KarkenPemeriksaan::updateOrCreate(
            ['pj_kuda_id' => $pjKudaId, 'pml_id' => $request->pml_id],
            $data
        );

        return back()->with('sukses', 'Karken pemeriksaan berhasil disimpan.');
    }
}

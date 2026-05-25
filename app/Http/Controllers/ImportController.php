<?php

namespace App\Http\Controllers;

use App\Imports\WilayahImport;
use App\Models\ImportLog;
use App\Models\Wilayah;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    // Halaman import Excel (bisa diakses siapa saja)
    public function create()
    {
        $riwayat      = ImportLog::orderByDesc('imported_at')->take(10)->get();
        $totalWilayah = Wilayah::count();

        // Rentang region yang tersedia (untuk referensi admin saat assign)
        $regionMin = Wilayah::min('region');
        $regionMax = Wilayah::max('region');

        return view('import.index', compact('riwayat', 'totalWilayah', 'regionMin', 'regionMax'));
    }

    // Proses upload file Excel
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:20480', // max 20MB
        ]);

        $file   = $request->file('file');
        $import = new WilayahImport();

        try {
            Excel::import($import, $file);

            $adaError = count($import->getErrors()) > 0;
            $status   = $adaError
                ? ($import->getBerhasil() + $import->getDiperbarui() > 0 ? 'sebagian' : 'gagal')
                : 'sukses';

            ImportLog::create([
                'nama_file'         => $file->getClientOriginalName(),
                'status'            => $status,
                'total_baris'       => $import->getTotal(),
                'berhasil_diimport' => $import->getBerhasil(),
                'diperbarui'        => $import->getDiperbarui(),
                'keterangan'        => $adaError ? implode("\n", array_slice($import->getErrors(), 0, 20)) : null,
            ]);

            $pesan = "Import selesai: {$import->getBerhasil()} data baru, {$import->getDiperbarui()} diperbarui dari {$import->getTotal()} baris.";

            return $status === 'gagal'
                ? back()->with('error', 'Import gagal. Periksa format file.')
                : back()->with('sukses', $pesan);

        } catch (\Exception $e) {
            ImportLog::create([
                'nama_file'         => $file->getClientOriginalName(),
                'status'            => 'gagal',
                'total_baris'       => 0,
                'berhasil_diimport' => 0,
                'diperbarui'        => 0,
                'keterangan'        => $e->getMessage(),
            ]);

            return back()->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }
}

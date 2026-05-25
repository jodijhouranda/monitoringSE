<?php

namespace App\Imports;

use App\Models\Wilayah;
use App\Models\ImportLog;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class WilayahImport implements ToCollection, WithHeadingRow
{
    protected int $berhasil  = 0;
    protected int $diperbarui = 0;
    protected int $total     = 0;
    protected array $errors  = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $this->total++;

            try {
                $region = trim($row['region'] ?? '');

                if (empty($region)) {
                    $this->errors[] = "Baris {$this->total}: kolom 'region' kosong, dilewati.";
                    continue;
                }

                // updateOrCreate berdasarkan region (kode unik 16 digit)
                // Jika region sudah ada → update datanya
                // Jika belum → insert baru
                $sudahAda = Wilayah::where('region', $region)->exists();

                Wilayah::updateOrCreate(
                    ['region' => $region],
                    [
                        'kdprov'        => trim($row['kdprov']   ?? ''),
                        'nmprov'        => trim($row['nmprov']   ?? ''),
                        'kdkab'         => trim($row['kdkab']    ?? ''),
                        'nmkab'         => trim($row['nmkab']    ?? ''),
                        'kdkec'         => trim($row['kdkec']    ?? ''),
                        'nmkec'         => trim($row['nmkec']    ?? ''),
                        'kddesa'        => trim($row['kddesa']   ?? ''),
                        'nmdesa'        => trim($row['nmdesa']   ?? ''),
                        'kdsls'         => trim($row['kdsls']    ?? ''),
                        'nmsls'         => trim($row['nmsls']    ?? ''),
                        'kdsubsls'      => trim($row['kdsubsls'] ?? ''),
                        'nmsubsls'      => trim($row['nmsubsls'] ?? ''),
                        'jumlah_target' => intval($row['jumlah_target'] ?? 0),
                    ]
                );

                $sudahAda ? $this->diperbarui++ : $this->berhasil++;

            } catch (\Exception $e) {
                $this->errors[] = "Baris {$this->total}: " . $e->getMessage();
            }
        }
    }

    public function getBerhasil(): int    { return $this->berhasil; }
    public function getDiperbarui(): int  { return $this->diperbarui; }
    public function getTotal(): int       { return $this->total; }
    public function getErrors(): array    { return $this->errors; }
}

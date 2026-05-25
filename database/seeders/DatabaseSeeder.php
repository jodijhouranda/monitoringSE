<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PjKuda;
use App\Models\Pml;
use App\Models\Pcl;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pjKudaList = [
            [
                'nama' => 'Budi Santoso',
                'pmls' => [
                    ['nama' => 'Ahmad Fauzi', 'pcls' => ['Siti Rahayu', 'Dewi Lestari']],
                    ['nama' => 'Rina Wati',   'pcls' => ['Joko Susilo', 'Bambang']],
                ],
            ],
            [
                'nama' => 'Sari Dewi',
                'pmls' => [
                    ['nama' => 'Hendra Putra', 'pcls' => ['Lisa Amelia', 'Fajar Nugroho']],
                    ['nama' => 'Wulan Sari',   'pcls' => ['Rudi Hartono']],
                ],
            ],
            [
                'nama' => 'Agus Prasetyo',
                'pmls' => [
                    ['nama' => 'Dian Pratiwi', 'pcls' => ['Eko Wahyudi', 'Novi Andriani']],
                ],
            ],
        ];

        $totalPml = 0;
        $totalPcl = 0;

        foreach ($pjKudaList as $pkData) {
            $pjk = PjKuda::create(['nama' => $pkData['nama']]);

            foreach ($pkData['pmls'] as $pmlData) {
                $pml = Pml::create([
                    'pj_kuda_id' => $pjk->id,
                    'nama'       => $pmlData['nama'],
                ]);
                $totalPml++;

                foreach ($pmlData['pcls'] as $pclNama) {
                    Pcl::create([
                        'pml_id' => $pml->id,
                        'nama'   => $pclNama,
                    ]);
                    $totalPcl++;
                }
            }
        }

        $this->command->info('Seeder selesai!');
        $this->command->info('  - ' . count($pjKudaList) . ' PJ Kuda dibuat');
        $this->command->info('  - ' . $totalPml . ' PML dibuat');
        $this->command->info('  - ' . $totalPcl . ' PCL dibuat');
        $this->command->info('  Wilayah kerja di-assign manual lewat halaman /wilayah-kerja setelah import data.');
    }
}
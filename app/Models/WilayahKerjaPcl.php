<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Collection;

class WilayahKerjaPcl extends Model
{
    protected $table = 'wilayah_kerja_pcl';

    protected $fillable = [
        'pcl_id',
        'region_dari',
        'region_sampai',
        'keterangan',
    ];

    public function pcl(): BelongsTo
    {
        return $this->belongsTo(Pcl::class, 'pcl_id');
    }

    // Ambil semua wilayah yang masuk dalam rentang ini
    public function wilayahsDalamRentang(): Collection
    {
        return Wilayah::whereBetween('region', [$this->region_dari, $this->region_sampai])
            ->orderBy('region')
            ->get();
    }

    // Static: ambil semua wilayah milik PCL tertentu (gabungan semua rentang)
    public static function wilayahMilikPcl(?int $pclId): Collection
    {
        // Guard: jika pcl_id null (model belum tersimpan), return collection kosong
        if (is_null($pclId)) return new Collection();

        $rentangs = self::where('pcl_id', $pclId)->get();

        if ($rentangs->isEmpty()) return new Collection();

        $query = Wilayah::query();

        $query->where(function ($q) use ($rentangs) {
            foreach ($rentangs as $rentang) {
                $q->orWhereBetween('region', [$rentang->region_dari, $rentang->region_sampai]);
            }
        });

        return $query->orderBy('region')->get();
    }

    // Hitung jumlah SLS dalam rentang ini (preview sebelum simpan)
    public static function previewRentang(string $dari, string $sampai): array
    {
        $wilayahs = Wilayah::whereBetween('region', [$dari, $sampai])
            ->orderBy('region')
            ->get(['region', 'nmsls', 'nmsubsls', 'nmdesa', 'nmkec']);

        return [
            'jumlah'   => $wilayahs->count(),
            'wilayahs' => $wilayahs,
        ];
    }
}

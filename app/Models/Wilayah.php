<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilayah extends Model
{
    protected $table = 'wilayah';

    protected $fillable = [
        'region',
        'kdprov', 'nmprov',
        'kdkab',  'nmkab',
        'kdkec',  'nmkec',
        'kddesa', 'nmdesa',
        'kdsls',  'nmsls',
        'kdsubsls', 'nmsubsls',
        'jumlah_target',
    ];

    // Data sensus untuk wilayah ini (bisa banyak PCL kalau pernah diassign)
    public function dataSensus(): HasMany
    {
        return $this->hasMany(DataSensus::class, 'wilayah_id');
    }

    // Data sensus untuk PCL tertentu
    public function dataSensusUntukPcl(int $pclId): ?DataSensus
    {
        return $this->dataSensus()->where('pcl_id', $pclId)->first();
    }

    public function karkenPengawasan(): HasMany
    {
        return $this->hasMany(KarkenPengawasan::class, 'wilayah_id');
    }

    // Label SLS untuk UI
    public function getLabelSlsAttribute(): string
    {
        return $this->nmsls ?? $this->nmsubsls ?? '-';
    }

    // Scope: filter berdasarkan rentang region (digunakan oleh PCL)
    public function scopeDalamRentang($query, string $dari, string $sampai)
    {
        return $query->whereBetween('region', [$dari, $sampai]);
    }
}

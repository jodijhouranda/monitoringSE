<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pml extends Model
{
    protected $table = 'pml';

    protected $fillable = ['pj_kuda_id', 'nama'];

    public function pjKuda(): BelongsTo
    {
        return $this->belongsTo(PjKuda::class, 'pj_kuda_id');
    }

    public function pcls(): HasMany
    {
        return $this->hasMany(Pcl::class, 'pml_id');
    }

    public function karkenPemeriksaan(): HasMany
    {
        return $this->hasMany(KarkenPemeriksaan::class, 'pml_id');
    }
}

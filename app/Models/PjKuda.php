<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PjKuda extends Model
{
    protected $table = 'pj_kuda';

    protected $fillable = ['nama'];

    public function pmls(): HasMany
    {
        return $this->hasMany(Pml::class, 'pj_kuda_id');
    }

    public function karkenPengawasan(): HasMany
    {
        return $this->hasMany(KarkenPengawasan::class, 'pj_kuda_id');
    }

    public function karkenPemeriksaan(): HasMany
    {
        return $this->hasMany(KarkenPemeriksaan::class, 'pj_kuda_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PjKuda extends Authenticatable
{
    protected $table = 'pj_kuda';

    protected $fillable = ['nama', 'email', 'google_id', 'avatar', 'is_super_admin'];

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

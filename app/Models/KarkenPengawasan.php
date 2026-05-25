<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KarkenPengawasan extends Model
{
    protected $table = 'karken_pengawasan';

    protected $fillable = [
        'pj_kuda_id',
        'wilayah_id',
        'tanggal_pengawasan',
        'jumlah_ruta_diawasi',
        'temuan_lapangan',
        'foto_dokumentasi',
    ];

    protected $casts = [
        'tanggal_pengawasan' => 'date',
    ];

    public function pjKuda(): BelongsTo
    {
        return $this->belongsTo(PjKuda::class, 'pj_kuda_id');
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }
}

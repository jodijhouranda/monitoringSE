<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataSensus extends Model
{
    protected $table = 'data_sensus';

    protected $fillable = [
        'pcl_id',
        'wilayah_id',
        'jumlah_selesai',
        'sls_selesai_didata',
        'jumlah_usaha_luar_bku',
        'sudah_diperiksa_pj_kuda',
    ];

    public function pcl(): BelongsTo
    {
        return $this->belongsTo(Pcl::class, 'pcl_id');
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }
}

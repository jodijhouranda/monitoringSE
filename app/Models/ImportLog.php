<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportLog extends Model
{
    protected $table = 'import_log';

    protected $fillable = [
        'nama_file',
        'status',
        'total_baris',
        'berhasil_diimport',
        'diperbarui',
        'keterangan',
        'imported_at',
    ];

    protected $casts = [
        'imported_at' => 'datetime',
    ];
}

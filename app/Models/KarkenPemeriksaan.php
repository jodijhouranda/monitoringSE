<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KarkenPemeriksaan extends Model
{
    protected $table = 'karken_pemeriksaan';

    protected $fillable = [
        'pj_kuda_id', 'pml_id',

        // Blok 1 - SE2026
        'r13g_sesuai', 'r13g_tidak_sesuai', 'r13g_catatan',
        'r13h_sesuai', 'r13h_tidak_sesuai', 'r13h_catatan',
        'r16_sesuai',  'r16_tidak_sesuai',  'r16_catatan',
        'r17_sesuai',  'r17_tidak_sesuai',  'r17_catatan',
        'r24_sesuai',  'r24_tidak_sesuai',  'r24_catatan',
        'r26_r30_sesuai', 'r26_r30_tidak_sesuai', 'r26_r30_catatan',
        'r27_r31_sesuai', 'r27_r31_tidak_sesuai', 'r27_r31_catatan',
        'r28_r32_sesuai', 'r28_r32_tidak_sesuai', 'r28_r32_catatan',

        // Blok 2 - Sosial Ekonomi
        'r1_sesuai',  'r1_tidak_sesuai',  'r1_catatan',
        'r5_sesuai',  'r5_tidak_sesuai',  'r5_catatan',
        'r9_sesuai',  'r9_tidak_sesuai',  'r9_catatan',
        'r19_sesuai', 'r19_tidak_sesuai', 'r19_catatan',
        'r22_sesuai', 'r22_tidak_sesuai', 'r22_catatan',
        'r23_sesuai', 'r23_tidak_sesuai', 'r23_catatan',
        'r35_sesuai', 'r35_tidak_sesuai', 'r35_catatan',
        'r36_sesuai', 'r36_tidak_sesuai', 'r36_catatan',
    ];

    protected $casts = [
        'r13g_sesuai' => 'boolean', 'r13g_tidak_sesuai' => 'boolean',
        'r13h_sesuai' => 'boolean', 'r13h_tidak_sesuai' => 'boolean',
        'r16_sesuai'  => 'boolean', 'r16_tidak_sesuai'  => 'boolean',
        'r17_sesuai'  => 'boolean', 'r17_tidak_sesuai'  => 'boolean',
        'r24_sesuai'  => 'boolean', 'r24_tidak_sesuai'  => 'boolean',
        'r26_r30_sesuai' => 'boolean', 'r26_r30_tidak_sesuai' => 'boolean',
        'r27_r31_sesuai' => 'boolean', 'r27_r31_tidak_sesuai' => 'boolean',
        'r28_r32_sesuai' => 'boolean', 'r28_r32_tidak_sesuai' => 'boolean',
        'r1_sesuai'  => 'boolean', 'r1_tidak_sesuai'  => 'boolean',
        'r5_sesuai'  => 'boolean', 'r5_tidak_sesuai'  => 'boolean',
        'r9_sesuai'  => 'boolean', 'r9_tidak_sesuai'  => 'boolean',
        'r19_sesuai' => 'boolean', 'r19_tidak_sesuai' => 'boolean',
        'r22_sesuai' => 'boolean', 'r22_tidak_sesuai' => 'boolean',
        'r23_sesuai' => 'boolean', 'r23_tidak_sesuai' => 'boolean',
        'r35_sesuai' => 'boolean', 'r35_tidak_sesuai' => 'boolean',
        'r36_sesuai' => 'boolean', 'r36_tidak_sesuai' => 'boolean',
    ];

    public function pjKuda(): BelongsTo
    {
        return $this->belongsTo(PjKuda::class, 'pj_kuda_id');
    }

    public function pml(): BelongsTo
    {
        return $this->belongsTo(Pml::class, 'pml_id');
    }
}

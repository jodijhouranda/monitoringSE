<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Collection;

class Pcl extends Model
{
    protected $table = 'pcl';

    protected $fillable = ['pml_id', 'nama'];

    public function pml(): BelongsTo
    {
        return $this->belongsTo(Pml::class, 'pml_id');
    }

    // Relasi Eloquent ke tabel wilayah_kerja_pcl
    public function wilayahKerjas(): HasMany
    {
        return $this->hasMany(WilayahKerjaPcl::class, 'pcl_id');
    }

    public function dataSensus(): HasMany
    {
        return $this->hasMany(DataSensus::class, 'pcl_id');
    }

    // BUKAN relasi — method biasa untuk ambil wilayah lewat rentang
    // Nama sengaja berbeda agar tidak konflik dengan Eloquent
    public function ambilWilayahs(): Collection
    {
        return WilayahKerjaPcl::wilayahMilikPcl($this->id);
    }

    public function jumlahSls(): int
    {
        return WilayahKerjaPcl::wilayahMilikPcl($this->id)->count();
    }
}
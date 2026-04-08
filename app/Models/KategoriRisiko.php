<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriRisiko extends Model
{
    protected $guarded = [];
    protected $table = 'kategori_risikos';

    public function subKategoriRisikos()
    {
        return $this->hasMany(SubKategoriRisiko::class, 'kategori_risiko_id');
    }

    public function daftarRisikos()
    {
        return $this->hasMany(DaftarRisiko::class);
    }
}

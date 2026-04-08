<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubKategoriRisiko extends Model
{
    protected $guarded = [];
    protected $table = 'sub_kategori_risikos';

    public function kategoriRisiko()
    {
        return $this->belongsTo(KategoriRisiko::class, 'kategori_risiko_id');
    }

    public function risikos()
    {
        return $this->hasMany(Risiko::class);
    }

    public function daftarRisikos()
    {
        return $this->hasMany(DaftarRisiko::class);
    }
}

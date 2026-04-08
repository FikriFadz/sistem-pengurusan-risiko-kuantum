<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Risiko extends Model
{
    protected $guarded = [];
    protected $table = 'risikos';

    public function subKategoriRisiko()
    {
        return $this->belongsTo(SubKategoriRisiko::class);
    }

    public function daftarRisikos()
    {
        return $this->hasMany(DaftarRisiko::class, 'risiko_id');
    }
}

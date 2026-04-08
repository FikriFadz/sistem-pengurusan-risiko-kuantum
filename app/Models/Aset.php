<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    protected $guarded = [];
    protected $table = 'asets';

    public function agensi()
    {
        return $this->belongsTo(Agensi::class);
    }

    public function jenisAset()
    {
        return $this->belongsTo(JenisAset::class, 'jenis_aset_id');
    }

    public function daftarRisikos()
    {
        return $this->hasMany(DaftarRisiko::class);
    }
}

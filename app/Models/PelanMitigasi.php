<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelanMitigasi extends Model
{
    protected $guarded = [];
    protected $table = 'pelan_mitigasis';

    public function daftarRisiko()
    {
        return $this->belongsTo(DaftarRisiko::class);
    }
}

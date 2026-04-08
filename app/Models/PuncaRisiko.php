<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PuncaRisiko extends Model
{
    protected $guarded = [];
    protected $table = 'punca_risikos';

    public function kategoriPuncaRisiko()
    {
        return $this->belongsTo(KategoriPuncaRisiko::class, 'kategori_punca_risiko_id');
    }
}

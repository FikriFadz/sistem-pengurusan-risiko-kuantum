<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agensi extends Model
{
    protected $guarded = [];
    protected $table = 'agensis';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function asets()
    {
        return $this->hasMany(Aset::class);
    }

    public function daftarRisikos()
    {
        //return $this->hasMany(DaftarRisiko::class);
        return $this->hasMany(DaftarRisiko::class, 'agensi_id', 'id');
    }
}

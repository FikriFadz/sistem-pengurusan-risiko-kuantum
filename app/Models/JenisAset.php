<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisAset extends Model
{
    protected $guarded = [];
    protected $table = 'jenis_asets';

    public function asets()
    {
        return $this->hasMany(Aset::class);
    }
}

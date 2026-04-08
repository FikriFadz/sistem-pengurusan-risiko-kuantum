<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaftarRisiko extends Model
{
    protected $guarded = [];
    protected $table = 'daftar_risikos';

    public function agensi()
    {
        //return $this->belongsTo(Agensi::class);
        return $this->belongsTo(Agensi::class, 'agensi_id', 'id');
    }

    public function aset()
    {
        return $this->belongsTo(Aset::class);
    }

    public function kategoriRisiko()
    {
        return $this->belongsTo(KategoriRisiko::class);
    }

    public function subKategoriRisiko()
    {
        return $this->belongsTo(SubKategoriRisiko::class);
    }

    public function risiko()
    {
        return $this->belongsTo(Risiko::class, 'risiko_id');
    }

    public function kategoriPuncaRisiko()
    {
        return $this->belongsTo(KategoriPuncaRisiko::class);
    }

    public function pelanMitigasis()
    {
        return $this->hasMany(PelanMitigasi::class);
    }

    /**
     * Calculate risk score
     */
    public function calculateSkorRisiko()
    {
        return $this->impak * $this->kebarangkalian;
    }

    /**
     * Get risk level based on score
     */
    public function getTahapRisiko()
    {
        $skor = $this->skor_risiko;
        if ($skor >= 16) {
            return 'Sangat Tinggi';
        } elseif ($skor >= 12) {
            return 'Tinggi';
        } elseif ($skor >= 8) {
            return 'Sederhana';
        } elseif ($skor >= 4) {
            return 'Rendah';
        } else {
            return 'Sangat Rendah';
        }
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('daftar_risikos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agensi_id')->constrained('agensis');
            $table->foreignId('aset_id')->constrained('asets');
            $table->foreignId('kategori_risiko_id')->constrained('kategori_risikos');
            $table->foreignId('sub_kategori_risiko_id')->constrained('sub_kategori_risikos');
            $table->foreignId('risiko_id')->constrained('risikos');
            $table->foreignId('kategori_punca_risiko_id')->constrained('kategori_punca_risikos');
            $table->foreignId('punca_risiko_id')->constrained('punca_risikos');
            $table->integer('impak')->default(0);
            $table->integer('kebarangkalian')->default(0);
            $table->integer('skor_risiko')->default(0);
            $table->string('tahap_risiko')->nullable();
            $table->text('kawalan_sediada')->nullable();
            $table->text('pelan_mitigasi')->nullable();
            $table->string('pemilik_risiko')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daftar_risikos');
    }
};

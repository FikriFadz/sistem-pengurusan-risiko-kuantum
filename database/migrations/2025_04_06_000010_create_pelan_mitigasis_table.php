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
        Schema::create('pelan_mitigasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daftar_risiko_id')->constrained('daftar_risikos');
            $table->text('perihalan');
            $table->string('status')->default('belum_dimulai');
            $table->date('tarikh_mula')->nullable();
            $table->date('tarikh_tamat')->nullable();
            $table->string('penanggung_jawab')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelan_mitigasis');
    }
};

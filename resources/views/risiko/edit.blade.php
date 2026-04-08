@extends('layouts.app')

@section('title', 'Edit Risiko - Sistem Pengurusan Risiko Kuantum')

@section('content')
<div>
    <h1 style="margin-bottom: 2rem;">Edit Risiko</h1>

    <div class="card">
        <form action="{{ route('agensi.risiko.update', $daftarRisiko->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                <div class="form-group">
                    <label for="impak">Impak (1-5)</label>
                    <input type="number" id="impak" name="impak" min="1" max="5" value="{{ $daftarRisiko->impak }}" required>
                </div>

                <div class="form-group">
                    <label for="kebarangkalian">Kebarangkalian (1-5)</label>
                    <input type="number" id="kebarangkalian" name="kebarangkalian" min="1" max="5" value="{{ $daftarRisiko->kebarangkalian }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="kawalan_sediada">Kawalan Sediada</label>
                <textarea id="kawalan_sediada" name="kawalan_sediada" required>{{ $daftarRisiko->kawalan_sediada }}</textarea>
            </div>

            <div class="form-group">
                <label for="pelan_mitigasi">Pelan Mitigasi</label>
                <textarea id="pelan_mitigasi" name="pelan_mitigasi" required>{{ $daftarRisiko->pelan_mitigasi }}</textarea>
            </div>

            <div class="form-group">
                <label for="pemilik_risiko">Pemilik Risiko</label>
                <input type="text" id="pemilik_risiko" name="pemilik_risiko" value="{{ $daftarRisiko->pemilik_risiko }}" required>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="{{ route('agensi.risiko.show', $daftarRisiko->id) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

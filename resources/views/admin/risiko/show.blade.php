@extends('layouts.app')

@section('title', 'Detail Risiko - Sistem Pengurusan Risiko Kuantum')

@section('content')
<div>
    <h1 style="margin-bottom: 2rem;">Detail Risiko</h1>

    <div class="card">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
                <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #ecf0f1; padding-bottom: 0.5rem;">Maklumat Umum</h3>
                <p><strong>Agensi:</strong> {{ $daftarRisiko->agensi->nama_agensi ?? 'N/A' }}</p>
                <p><strong>Aset:</strong> {{ $daftarRisiko->aset->nama_aset ?? 'N/A' }}</p>
                <p><strong>Risiko:</strong> {{ $daftarRisiko->risiko->nama ?? 'N/A' }}</p>
                <p><strong>Kategori:</strong> {{ $daftarRisiko->kategoriRisiko->nama ?? 'N/A' }}</p>
                <p><strong>Sub Kategori:</strong> {{ $daftarRisiko->subKategoriRisiko->nama ?? 'N/A' }}</p>
                <p><strong>Punca Risiko:</strong> {{ $daftarRisiko->kategoriPuncaRisiko->nama ?? 'N/A' }}</p>
            </div>

            <div>
                <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #ecf0f1; padding-bottom: 0.5rem;">Penilaian Risiko</h3>
                <p><strong>Impak:</strong> {{ $daftarRisiko->impak }} / 5</p>
                <p><strong>Kebarangkalian:</strong> {{ $daftarRisiko->kebarangkalian }} / 5</p>
                <p><strong>Skor Risiko:</strong> {{ $daftarRisiko->skor_risiko }}</p>
                <p><strong>Tahap Risiko:</strong>
                    <span class="badge badge-@if($daftarRisiko->tahap_risiko == 'Sangat Tinggi') danger @elseif($daftarRisiko->tahap_risiko == 'Tinggi') warning @else info @endif">
                        {{ $daftarRisiko->tahap_risiko }}
                    </span>
                </p>
            </div>
        </div>

        <hr style="margin: 2rem 0; border: none; border-top: 1px solid #ecf0f1;">

        <h3 style="margin-bottom: 1rem;">Kawalan Sediada</h3>
        <div style="background-color: #f9f9f9; padding: 1rem; border-left: 4px solid #3498db; margin-bottom: 1.5rem;">
            {!! nl2br(e($daftarRisiko->kawalan_sediada)) !!}
        </div>

        <h3 style="margin-bottom: 1rem;">Pelan Mitigasi</h3>
        <div style="background-color: #f9f9f9; padding: 1rem; border-left: 4px solid #27ae60; margin-bottom: 1.5rem;">
            {!! nl2br(e($daftarRisiko->pelan_mitigasi)) !!}
        </div>

        <p><strong>Pemilik Risiko:</strong> {{ $daftarRisiko->pemilik_risiko }}</p>

        @if(Auth::user()->isAgensi() && $daftarRisiko->agensi_id === Auth::user()->agensi->id)
            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <a href="{{ route('risiko.edit', $daftarRisiko->id) }}" class="btn btn-primary">Edit</a>
                <form action="{{ route('risiko.destroy', $daftarRisiko->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Pastikan anda ingin menghapus risiko ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
                <a href="{{ route('risiko.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        @else
            <div style="margin-top: 2rem;">
                <a href="{{ route('risiko.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        @endif
    </div>

    @if($pelanMitigasi->count() > 0)
        <div class="card" style="margin-top: 2rem;">
            <h2 style="margin-bottom: 1.5rem;">Pelan Mitigasi Detail</h2>
            <table>
                <thead>
                    <tr>
                        <th>Perihalan</th>
                        <th>Status</th>
                        <th>Tarikh Mula</th>
                        <th>Tarikh Tamat</th>
                        <th>Penanggung Jawab</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pelanMitigasi as $plan)
                        <tr>
                            <td>{{ $plan->perihalan }}</td>
                            <td>
                                <span class="badge badge-@if($plan->status == 'selesai') success @elseif($plan->status == 'dalam_proses') warning @else info @endif">
                                    {{ ucfirst(str_replace('_', ' ', $plan->status)) }}
                                </span>
                            </td>
                            <td>{{ $plan->tarikh_mula ? \Carbon\Carbon::parse($plan->tarikh_mula)->format('d/m/Y') : '-' }}</td>
                            <td>{{ $plan->tarikh_tamat ? \Carbon\Carbon::parse($plan->tarikh_tamat)->format('d/m/Y') : '-' }}</td>
                            <td>{{ $plan->penanggung_jawab }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

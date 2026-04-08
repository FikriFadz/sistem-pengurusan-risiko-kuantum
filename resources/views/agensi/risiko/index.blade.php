@extends('layouts.app')

@section('title', 'Senarai Risiko - Sistem Pengurusan Risiko Kuantum')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <div style="background: white; padding: 2rem; margin-bottom: 2rem; border-radius: 8px; border-bottom: 3px solid #2563eb; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <div>
            <h1 style="margin: 0; font-size: 2rem; color: #2563eb; font-weight: 700;">⚠️ Senarai Risiko Organisasi Saya</h1>
            <p style="margin: 0.5rem 0 0 0; color: #4b5563; font-size: 0.95rem;">Rekod semua risiko yang telah didaftarkan</p>
        </div>
        <a href="{{ route('agensi.risiko.create') }}" style="padding: 0.7rem 1.5rem; background: #2563eb; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; white-space: nowrap; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">➕ Daftar Risiko Baru</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #2563eb; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <p style="margin: 0 0 0.5rem 0; color: #4b5563; font-size: 0.9rem; font-weight: 600;">TOTAL RISIKO</p>
            <p style="margin: 0; font-size: 2.5rem; font-weight: 700; color: #2563eb;">{{ $daftarRisiko->count() }}</p>
        </div>
        <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #dc2626; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <p style="margin: 0 0 0.5rem 0; color: #4b5563; font-size: 0.9rem; font-weight: 600;">SANGAT TINGGI</p>
            <p style="margin: 0; font-size: 2.5rem; font-weight: 700; color: #dc2626;">{{ $daftarRisiko->where('tahap_risiko', 'Sangat Tinggi')->count() }}</p>
        </div>
        <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #ea580c; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <p style="margin: 0 0 0.5rem 0; color: #4b5563; font-size: 0.9rem; font-weight: 600;">TINGGI</p>
            <p style="margin: 0; font-size: 2.5rem; font-weight: 700; color: #ea580c;">{{ $daftarRisiko->where('tahap_risiko', 'Tinggi')->count() }}</p>
        </div>
        <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #7c3aed; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <p style="margin: 0 0 0.5rem 0; color: #4b5563; font-size: 0.9rem; font-weight: 600;">SEDERHANA/RENDAH</p>
            <p style="margin: 0; font-size: 2.5rem; font-weight: 700; color: #7c3aed;">{{ $daftarRisiko->where('tahap_risiko', 'Sederhana')->count() + $daftarRisiko->where('tahap_risiko', 'Rendah')->count() }}</p>
        </div>
    </div>

    <div class="card" style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.05); border: 1px solid #e8eef5;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #2563eb;">
                        <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">ASET</th>
                        <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">RISIKO</th>
                        <th style="padding: 1rem; text-align: center; color: #2563eb; font-weight: 700; font-size: 0.9rem;">IMPAK</th>
                        <th style="padding: 1rem; text-align: center; color: #2563eb; font-weight: 700; font-size: 0.9rem;">KEMUNGKINAN</th>
                        <th style="padding: 1rem; text-align: center; color: #2563eb; font-weight: 700; font-size: 0.9rem;">SKOR</th>
                        <th style="padding: 1rem; text-align: center; color: #2563eb; font-weight: 700; font-size: 0.9rem;">TAHAP</th>
                        <th style="padding: 1rem; text-align: center; color: #2563eb; font-weight: 700; font-size: 0.9rem;">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daftarRisiko->sortByDesc('skor_risiko') as $risiko)
                        <tr style="border-bottom: 1px solid #f0f5fa; transition: background 0.2s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                            <td style="padding: 1rem; color: #4b5563;">{{ $risiko->aset->nama_aset ?? '-' }}</td>
                            <td style="padding: 1rem; color: #4b5563;">{{ $risiko->risiko->nama ?? '-' }}</td>
                            <td style="padding: 1rem; text-align: center; color: #374151; font-weight: 600;">{{ $risiko->impak }}/5</td>
                            <td style="padding: 1rem; text-align: center; color: #374151; font-weight: 600;">{{ $risiko->kebarangkalian }}/5</td>
                            <td style="padding: 1rem; text-align: center; color: #2563eb; font-weight: 700; font-size: 1.1rem;">{{ $risiko->skor_risiko }}</td>
                            <td style="padding: 1rem; text-align: center;">
                                <span style="display: inline-block; padding: 0.4rem 0.8rem; border-radius: 4px; font-weight: 600; font-size: 0.85rem; @if($risiko->tahap_risiko == 'Sangat Tinggi') background: #fee2e2; color: #991b1b; @elseif($risiko->tahap_risiko == 'Tinggi') background: #ffedd5; color: #92400e; @else background: #ede9fe; color: #5b21b6; @endif">
                                    {{ $risiko->tahap_risiko }}
                                </span>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <div style="display: flex; gap: 0.4rem; justify-content: center; align-items: center; min-width: 220px;">
                                    <a href="{{ route('agensi.risiko.show', $risiko->id) }}" style="flex: 1; padding: 0.4rem 0.6rem; border-radius: 4px; background: #2563eb; color: white; text-decoration: none; font-size: 0.7rem; font-weight: 700; text-align: center; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">👁️ LIHAT</a>

                                    <a href="{{ route('agensi.risiko.edit', $risiko->id) }}" style="flex: 1; padding: 0.4rem 0.6rem; border-radius: 4px; background: #7c3aed; color: white; text-decoration: none; font-size: 0.7rem; font-weight: 700; text-align: center; transition: background 0.2s;" onmouseover="this.style.background='#6d28d9'" onmouseout="this.style.background='#7c3aed'">✏️ EDIT</a>

                                    <form action="{{ route('agensi.risiko.destroy', $risiko->id) }}" method="POST" style="flex: 1; margin: 0;" onsubmit="return confirm('Pastikan anda ingin menghapus risiko ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="width: 100%; padding: 0.4rem 0.6rem; border-radius: 4px; background: #dc2626; color: white; border: none; font-size: 0.7rem; font-weight: 700; cursor: pointer; text-align: center; transition: background 0.2s;" onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">🗑️ HAPUS</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($daftarRisiko->hasPages())
    <div style="margin-top: 2rem; display: flex; justify-content: center;">
        <div style="color: #4b5563;">
            {{ $daftarRisiko->links() }}
        </div>
    </div>
    @endif

    @if($daftarRisiko->count() == 0)
    <div style="text-align: center; padding: 4rem 2rem; color: #4b5563; background: white; border-radius: 8px; border: 1px dashed #cbd5e1; margin-top: 1rem;">
        <p style="font-size: 1.2rem; margin-bottom: 0.5rem; font-weight: 600;">📭 Tiada risiko yang terdaftar.</p>
        <p style="font-size: 0.95rem; margin-bottom: 1.5rem; color: #64748b;">Mulai daftarkan risiko organisasi anda untuk melihat senarai di sini.</p>
        <a href="{{ route('agensi.risiko.create') }}" style="padding: 0.6rem 1.2rem; background: #2563eb; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; display: inline-block; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">➕ Daftar Risiko Baru</a>
    </div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('title', 'Laporan Risiko - Sistem Pengurusan Risiko Kuantum')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <!-- Header -->
    <div style="background: white; padding: 2rem; margin-bottom: 2rem; border-radius: 8px; border-bottom: 3px solid #2563eb;">
        <h1 style="margin: 0; font-size: 2rem; color: #2563eb; font-weight: 700;">📊 Laporan Risiko Semua Agensi</h1>
        <p style="margin: 0.5rem 0 0 0; color: #4b5563; font-size: 0.95rem;">Panduan lengkap risiko yang telah didaftarkan di sistem</p>
    </div>

    <!-- Stats Cards -->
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

    <!-- Download Buttons for Top 10 High/Very High Risks -->
    <div style="display: flex; gap: 1rem; margin-bottom: 2rem; padding: 1.5rem; background: #f9fafb; border-radius: 8px; border-left: 4px solid #dc2626;">
        <div>
            <p style="margin: 0 0 1rem 0; color: #2563eb; font-weight: 600; font-size: 0.95rem;">⬇️ Download 10 Risiko Tertinggi:</p>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('admin.risiko.bulk-download-pdf') }}" style="display: inline-block; padding: 0.5rem 1.2rem; border-radius: 6px; background: #2563eb; color: white; text-decoration: none; font-size: 0.85rem; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">📄 Download PDF</a>
            <a href="{{ route('admin.risiko.bulk-download-csv') }}" style="display: inline-block; padding: 0.5rem 1.2rem; border-radius: 6px; background: #7c3aed; color: white; text-decoration: none; font-size: 0.85rem; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#6d28d9'" onmouseout="this.style.background='#7c3aed'">📊 Download CSV</a>
        </div>
    </div>

    <!-- Table -->
    <div class="card" style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f3f4f6; border-bottom: 2px solid #2563eb;">
                        <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">AGENSI</th>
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
                        <tr style="border-bottom: 1px solid #e5e7eb; transition: background 0.2s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                            <td style="padding: 1rem; color: #374151; font-weight: 500;">{{ $risiko->agensi->nama_agensi ?? '-' }}</td>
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
                                <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                    <a href="{{ route('admin.risiko.download-pdf', $risiko->id) }}" style="display: inline-block; padding: 0.4rem 0.8rem; border-radius: 4px; background: #2563eb; color: white; text-decoration: none; font-size: 0.75rem; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">📄 PDF</a>
                                    <a href="{{ route('admin.risiko.download-csv', $risiko->id) }}" style="display: inline-block; padding: 0.4rem 0.8rem; border-radius: 4px; background: #7c3aed; color: white; text-decoration: none; font-size: 0.75rem; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#6d28d9'" onmouseout="this.style.background='#7c3aed'">📊 CSV</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- <!-- Print Button -->
    <div style="margin-top: 2rem; text-align: center;">
        <button onclick="window.print()" style="padding: 0.7rem 1.5rem; background: #2563eb; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 0.95rem; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">🖨️ Cetak Laporan</button>
    </div> --}}
</div>

<style media="print">
    .navbar, .sidebar, .btn {
        display: none !important;
    }
    .main-content {
        margin-left: 0 !important;
    }
</style>

<style media="print">
    .navbar, .sidebar, .btn {
        display: none !important;
    }
    .main-content {
        margin-left: 0 !important;
    }
</style>
@endsection

@extends('layouts.app')

@section('title', 'Senarai Agensi - Sistem Pengurusan Risiko Kuantum')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <!-- Header -->
    <div style="background: white; padding: 2rem; margin-bottom: 2rem; border-radius: 8px; border-bottom: 3px solid #2563eb;">
        <h1 style="margin: 0; font-size: 2rem; color: #2563eb; font-weight: 700;">🏢 Senarai Agensi</h1>
        <p style="margin: 0.5rem 0 0 0; color: #4b5563; font-size: 0.95rem;">Lihat semua agensi yang telah berdaftar dalam sistem</p>
    </div>

    <!-- Stats Card -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #2563eb; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <p style="margin: 0 0 0.5rem 0; color: #4b5563; font-size: 0.9rem; font-weight: 600;">JUMLAH AGENSI</p>
            <p style="margin: 0; font-size: 2.5rem; font-weight: 700; color: #2563eb;">{{ $agensis->count() }}</p>
        </div>
    </div>

    <!-- Table -->
    <div class="card" style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f3f4f6; border-bottom: 2px solid #2563eb;">
                        <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">NAMA AGENSI</th>
                        <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">EMAIL KONTAK</th>
                        <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">TELEFON</th>
                        <th style="padding: 1rem; text-align: center; color: #2563eb; font-weight: 700; font-size: 0.9rem;">JUMLAH RISIKO</th>
                        <th style="padding: 1rem; text-align: center; color: #2563eb; font-weight: 700; font-size: 0.9rem;">JUMLAH ASET</th>
                        <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">TARIKH PENDAFTARAN</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($agensis as $agensi)
                        <tr style="border-bottom: 1px solid #e5e7eb; transition: background 0.2s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                            <td style="padding: 1rem; color: #374151; font-weight: 500;">{{ $agensi->nama_agensi }}</td>
                            <td style="padding: 1rem; color: #4b5563;">{{ $agensi->email_kontak ?? '-' }}</td>
                            <td style="padding: 1rem; color: #4b5563;">{{ $agensi->telefon ?? '-' }}</td>
                            <td style="padding: 1rem; text-align: center;">
                                <span style="display: inline-block; padding: 0.4rem 0.8rem; border-radius: 4px; font-weight: 600; font-size: 0.85rem; background: #fee2e2; color: #991b1b;">
                                    {{ $agensi->daftarRisikos->count() }}
                                </span>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <span style="display: inline-block; padding: 0.4rem 0.8rem; border-radius: 4px; font-weight: 600; font-size: 0.85rem; background: #dbeafe; color: #0c4a6e;">
                                    {{ $agensi->asets->count() }}
                                </span>
                            </td>
                            <td style="padding: 1rem; font-size: 0.9rem; color: #4b5563;">{{ $agensi->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($agensis->count() == 0)
    <div style="text-align: center; padding: 3rem; color: #4b5563; background: white; border-radius: 8px;">
        <p style="font-size: 1.2rem; margin-bottom: 1rem;">📭 Tiada agensi yang terdaftar.</p>
        <p style="font-size: 0.95rem;">Agensi akan muncul di sini setelah mereka mendaftar dalam sistem.</p>
    </div>
    @endif
</div>

@endsection

@extends('layouts.app')

@section('title', 'Pengurusan Aset - Sistem Pengurusan Risiko Kuantum')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <!-- Header -->
    <div style="background: white; padding: 2rem; margin-bottom: 2rem; border-radius: 8px; border-bottom: 3px solid #2563eb; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="margin: 0; font-size: 2rem; color: #2563eb; font-weight: 700;">🏢 Pengurusan Aset Organisasi Saya</h1>
            <p style="margin: 0.5rem 0 0 0; color: #4b5563; font-size: 0.95rem;">Senarai semua aset organisasi anda</p>
        </div>
        <a href="{{ route('agensi.aset.create') }}" style="padding: 0.7rem 1.5rem; background: #2563eb; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; white-space: nowrap; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">➕ Tambah Aset Baru</a>
    </div>

    <!-- Stats Card -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #2563eb; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <p style="margin: 0 0 0.5rem 0; color: #4b5563; font-size: 0.9rem; font-weight: 600;">JUMLAH ASET</p>
            <p style="margin: 0; font-size: 2.5rem; font-weight: 700; color: #2563eb;">{{ $aset->count() }}</p>
        </div>
    </div>

    <!-- Table -->
    <div class="card" style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f3f4f6; border-bottom: 2px solid #2563eb;">
                        <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">NAMA ASET</th>
                        <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">JENIS ASET</th>
                        <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">TARIKH DIBUAT</th>
                        <th style="padding: 1rem; text-align: center; color: #2563eb; font-weight: 700; font-size: 0.9rem;">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aset as $item)
                        <tr style="border-bottom: 1px solid #e5e7eb; transition: background 0.2s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                            <td style="padding: 1rem; color: #374151; font-weight: 500;">{{ $item->nama_aset }}</td>
                            <td style="padding: 1rem;">
                                <span style="display: inline-block; padding: 0.4rem 0.8rem; border-radius: 4px; font-weight: 600; font-size: 0.85rem; background: #dbeafe; color: #0c4a6e;">
                                    {{ $item->jenisAset->nama ?? 'N/A' }}
                                </span>
                            </td>
                            <td style="padding: 1rem; font-size: 0.9rem; color: #4b5563;">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td style="padding: 1rem; text-align: center;">
                                <a href="{{ route('agensi.aset.edit', $item->id) }}" style="display: inline-block; padding: 0.4rem 0.6rem; border-radius: 4px; background: #7c3aed; color: white; text-decoration: none; font-size: 0.75rem; font-weight: 600; margin-right: 0.25rem; transition: background 0.2s;" onmouseover="this.style.background='#6d28d9'" onmouseout="this.style.background='#7c3aed'">✏️ EDIT</a>
                                <form action="{{ route('agensi.aset.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Pastikan anda ingin menghapus aset ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="padding: 0.4rem 0.6rem; border-radius: 4px; background: #dc2626; color: white; border: none; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">🗑️ HAPUS</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($aset->hasPages())
    <div style="margin-top: 2rem;">
        <div style="color: #4b5563; text-align: center;">
            {{ $aset->links() }}
        </div>
    </div>
    @endif

    @if($aset->count() == 0)
    <div style="text-align: center; padding: 3rem; color: #4b5563; background: white; border-radius: 8px;">
        <p style="font-size: 1.2rem; margin-bottom: 1rem;">📪 Tiada aset yang terdaftar.</p>
        <p style="font-size: 0.95rem; margin-bottom: 1.5rem;">Mulai tambahkan aset organisasi anda sekarang.</p>
        <a href="{{ route('agensi.aset.create') }}" style="padding: 0.6rem 1.2rem; background: #2563eb; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; display: inline-block; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">➕ Tambah Aset Baru</a>
    </div>
    @endif
</div>

@endsection

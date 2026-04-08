@extends('layouts.app')

@section('title', 'Sub Kategori Risiko - Sistem Pengurusan Risiko Kuantum')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding-bottom: 2rem;">
    <div style="background: white; padding: 2rem; margin-bottom: 2rem; border-radius: 8px; border-bottom: 3px solid #2563eb; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
        <h1 style="margin: 0; font-size: 2rem; color: #2563eb; font-weight: 700;">📚 Pengurusan Sub Kategori Risiko</h1>
        <p style="margin: 0.5rem 0 0 0; color: #4b5563; font-size: 0.95rem;">Tambah dan kelola sub kategori risiko sistem</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">

        <div class="card" style="background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); padding: 2rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.5rem;">
                <h3 style="margin: 0; color: #2563eb; font-size: 1.1rem; font-weight: 700;">➕ Tambah Baru</h3>
            </div>
            <form action="{{ route('admin.data.sub-kategori-risiko.store') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="kategori_risiko_id" style="color: #2563eb; font-weight: 600; display: block; margin-bottom: 0.5rem;">📂 Kategori Utama</label>
                    <select id="kategori_risiko_id" name="kategori_risiko_id" required style="padding: 0.85rem 1rem; background: white; border: 1px solid #e5e7eb; border-radius: 6px; width: 100%; color: #374151; font-size: 0.95rem;">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="nama" style="color: #2563eb; font-weight: 600; display: block; margin-bottom: 0.5rem;">🏷️ Nama Sub Kategori</label>
                    <input type="text" id="nama" name="nama" required placeholder="Contoh: Ancaman Siber" style="padding: 0.85rem 1rem; background: white; border: 1px solid #e5e7eb; border-radius: 6px; width: 100%; color: #374151; font-size: 0.95rem;">
                </div>
                <button type="submit" style="width: 100%; padding: 0.85rem; font-weight: 600; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">✓ Simpan Sub Kategori</button>
            </form>
        </div>

        <div class="card" style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <div style="padding: 1.5rem; border-bottom: 1px solid #f3f4f6; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; color: #2563eb; font-size: 1.1rem; font-weight: 700;">📋 Senarai Sub Kategori</h3>
                <span style="background: #eff6ff; color: #2563eb; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem; font-weight: 700;">Total: {{ $subKategori->total() }}</span>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
                    <thead>
                        <tr style="background: #f3f4f6; border-bottom: 2px solid #2563eb;">
                            <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">SUB KATEGORI</th>
                            <th style="padding: 1rem; text-align: left; color: #2563eb; font-weight: 700; font-size: 0.9rem;">KATEGORI UTAMA</th>
                            <th style="padding: 1rem; text-align: center; color: #2563eb; font-weight: 700; font-size: 0.9rem; width: 150px;">TINDAKAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subKategori as $item)
                            <tr style="border-bottom: 1px solid #e5e7eb; transition: background 0.2s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                                <td style="padding: 1rem; color: #374151; font-weight: 500;">
                                    🏷️ {{ $item->nama }}
                                </td>
                                <td style="padding: 1rem; color: #6b7280;">
                                    <span style="background: #f1f5f9; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">
                                        📂 {{ $item->kategoriRisiko->nama ?? 'N/A' }}
                                    </span>
                                </td>
                                <td style="padding: 1rem;">
                                    <div style="display: flex; gap: 0.4rem; justify-content: center; align-items: center;">
                                        <form action="{{ route('admin.data.sub-kategori-risiko.destroy', $item->id) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Adakah anda pasti mahu menghapus sub kategori ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="padding: 0.4rem 0.7rem; border-radius: 4px; background: #dc2626; color: white; border: none; font-size: 0.7rem; font-weight: 700; cursor: pointer; white-space: nowrap; transition: background 0.2s;" onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">🗑️ HAPUS</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 3rem; color: #9ca3af;">
                                    📭 Tiada data sub kategori ditemui.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($subKategori->hasPages())
    <div style="margin-top: 2rem; display: flex; justify-content: center;">
        {{ $subKategori->links() }}
    </div>
    @endif
</div>

<style>
    input[type="text"]:focus,
    select:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1) !important;
        outline: none;
    }

    /* Scrollbar Styling */
    ::-webkit-scrollbar {
        height: 8px;
        width: 8px;
    }
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
@endsection

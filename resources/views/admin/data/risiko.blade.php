@extends('layouts.app')

@section('title', 'Risiko - Sistem Pengurusan Risiko Kuantum')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <!-- Header -->
    <div style="background: white; padding: 2rem; margin-bottom: 2rem; border-radius: 8px; border-bottom: 3px solid #2563eb;">
        <h1 style="margin: 0; font-size: 2rem; color: #2563eb; font-weight: 700;">⚠️ Pengurusan Risiko</h1>
        <p style="margin: 0.5rem 0 0 0; color: #4b5563; font-size: 0.95rem;">Tambah dan kelola daftar risiko sistem</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
        <!-- Form Tambah -->
        <div class="card" style="background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); padding: 2rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.5rem;">
                <h3 style="margin: 0; color: #2563eb; font-size: 1.1rem; font-weight: 700;">➕ Tambah Risiko Baru</h3>
            </div>

            <form action="{{ route('admin.data.risiko.store') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="sub_kategori_risiko_id" style="color: #2563eb; font-weight: 600; display: block; margin-bottom: 0.5rem;">📚 Sub Kategori Risiko</label>
                    <select id="sub_kategori_risiko_id" name="sub_kategori_risiko_id" required style="padding: 0.85rem 1rem; background: white; border: 1px solid #e5e7eb; border-radius: 6px; width: 100%; color: #374151; font-size: 0.95rem;">
                        <option value="">-- Pilih Sub Kategori --</option>
                        @foreach($subKategori as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="nama" style="color: #2563eb; font-weight: 600; display: block; margin-bottom: 0.5rem;">🏷️ Nama Risiko</label>
                    <input type="text" id="nama" name="nama" required placeholder="Masukkan nama risiko" style="padding: 0.85rem 1rem; background: white; border: 1px solid #e5e7eb; border-radius: 6px; width: 100%; color: #374151; font-size: 0.95rem;">
                    @error('nama')
                        <span style="color: #dc2626; font-size: 0.85rem; display: block; margin-top: 0.5rem;">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit" style="width: 100%; padding: 0.85rem; font-weight: 600; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">✓ Tambah Risiko</button>
            </form>

            @if(session('success'))
                <div style="margin-top: 1rem; background: #dcfce7; color: #166534; padding: 0.85rem; border-radius: 6px; border: 1px solid #bbf7d0;">
                    ✓ {{ session('success') }}
                </div>
            @endif
        </div>

        <!-- List -->
        <div class="card" style="background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); padding: 2rem;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <h3 style="margin: 0; color: #2563eb; font-size: 1.1rem; font-weight: 700;">📋 Senarai Risiko</h3>
                    <span style="background: #dbeafe; color: #0c4a6e; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.85rem; font-weight: 600;">{{ $risiko->count() }}</span>
                </div>
            </div>
            @if($risiko->count() > 0)
                <div style="max-height: 400px; overflow-y: auto; border-radius: 8px; border: 1px solid #e5e7eb;">
                    @foreach($risiko as $item)
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; padding: 1rem; border-bottom: 1px solid #e5e7eb; transition: background 0.2s;" onmouseover="this.style.background='#f9fafb';" onmouseout="this.style.background='white';">
                            <div style="flex: 1;">
                                <div style="color: #374151; font-weight: 500; margin-bottom: 0.3rem;">⚠️ {{ $item->nama }}</div>
                                <small style="color: #4b5563; font-size: 0.85rem;">📚 {{ $item->subKategoriRisiko->nama ?? 'N/A' }}</small>
                            </div>
                            <form action="{{ route('admin.data.risiko.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus risiko ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: #dc2626; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; margin-left: 1rem; transition: background 0.2s;" onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">🗑️ HAPUS</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 2rem; color: #4b5563;">
                    <p>📭 Tiada risiko.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Pagination untuk list -->
    @if($risiko->count() > 0)
        <div style="margin-top: 2rem;">
            <div style="color: #4b5563; text-align: center;">
                {{ $risiko->links() }}
            </div>
        </div>
    @endif
</div>

<style>
    input[type="text"]:focus,
    select:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1) !important;
    }
</style>
@endsection

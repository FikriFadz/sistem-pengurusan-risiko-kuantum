@extends('layouts.app')

@section('title', '➕ Tambah Aset - Sistem Pengurusan Risiko Kuantum')

@section('content')

<div style="max-width: 600px;">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">➕ Tambah Aset Baru</h1>
        <p style="color: #888; font-size: 0.95rem;">Daftarkan aset organisasi anda</p>
    </div>

    <div class="card">
        <form action="{{ route('agensi.aset.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="jenis_aset_id">🏷️ Jenis Aset <span style="color: #e74c3c;">*</span></label>
                <select id="jenis_aset_id" name="jenis_aset_id" required style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">
                    <option value="">-- Pilih Jenis Aset --</option>
                    @foreach($jenisAset as $item)
                        <option value="{{ $item->id }}" @if(old('jenis_aset_id') == $item->id) selected @endif>
                            📌 {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_aset_id')<span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="nama_aset">📝 Nama Aset <span style="color: #e74c3c;">*</span></label>
                <input type="text" id="nama_aset" name="nama_aset" placeholder="Contoh: Server Utama, Ruang Pegawai Utama" value="{{ old('nama_aset') }}" required style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">
                @error('nama_aset')<span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="penerangan">💬 Penerangan <span style="color: #999;">(Pilihan)</span></label>
                <textarea id="penerangan" name="penerangan" placeholder="Terangkan aset ini..." style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">{{ old('penerangan') }}</textarea>
                @error('penerangan')<span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>@enderror
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e8eef5;">
                <button type="submit" class="btn btn-success">✅ Tambah Aset</button>
                <a href="{{ route('agensi.aset.index') }}" class="btn btn-secondary">❌ Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection

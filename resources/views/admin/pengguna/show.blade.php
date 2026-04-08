@extends('layouts.app')

@section('title', 'Detail Pengguna - Sistem Pengurusan Risiko Kuantum')

@section('content')
<div>
    <h1 style="margin-bottom: 2rem;">Detail Pengguna</h1>

    <div class="card">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
                <p><strong>Nama:</strong> {{ $pengguna->nama }}</p>
                <p><strong>Email:</strong> {{ $pengguna->email }}</p>
                <p><strong>Peranan:</strong>
                    <span class="badge badge-@if($pengguna->peranan === 'admin') danger @else info @endif">
                        {{ ucfirst($pengguna->peranan) }}
                    </span>
                </p>
                <p><strong>Tarikh Dibuat:</strong> {{ $pengguna->created_at->format('d/m/Y H:i') }}</p>
            </div>

            @if($pengguna->agensi)
                <div>
                    <h3>Maklumat Agensi</h3>
                    <p><strong>Nama Agensi:</strong> {{ $pengguna->agensi->nama_agensi }}</p>
                    <p><strong>No. Telefon:</strong> {{ $pengguna->agensi->no_tel_agensi }}</p>
                    <p><strong>Website:</strong> {{ $pengguna->agensi->website ?: '-' }}</p>
                </div>
            @endif
        </div>

        <hr style="margin: 2rem 0; border: none; border-top: 1px solid #ecf0f1;">

        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('admin.pengguna.edit', $pengguna->id) }}" class="btn btn-primary">Edit</a>
            <form action="{{ route('admin.pengguna.destroy', $pengguna->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Pastikan anda ingin menghapus pengguna ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection

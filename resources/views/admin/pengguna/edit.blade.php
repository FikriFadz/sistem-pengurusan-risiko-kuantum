@extends('layouts.app')

@section('title', 'Edit Pengguna - Sistem Pengurusan Risiko Kuantum')

@section('content')
<div>
    <h1 style="margin-bottom: 2rem;">Edit Pengguna</h1>

    <div class="card">
        <form action="{{ route('admin.pengguna.update', $pengguna->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="{{ $pengguna->nama }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ $pengguna->email }}" required>
            </div>

            <div class="form-group">
                <label for="peranan">Peranan</label>
                <select id="peranan" name="peranan" required>
                    <option value="agensi" @if($pengguna->peranan === 'agensi') selected @endif>Agensi</option>
                    <option value="admin" @if($pengguna->peranan === 'admin') selected @endif>Admin</option>
                </select>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="{{ route('admin.pengguna.show', $pengguna->id) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

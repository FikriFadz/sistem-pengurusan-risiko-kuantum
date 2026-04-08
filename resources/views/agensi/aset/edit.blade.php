@extends('layouts.app')

@section('title', 'Edit Aset - Sistem Pengurusan Risiko Kuantum')

@section('content')
<div>
    <h1 style="margin-bottom: 2rem;">Edit Aset</h1>

    <div class="card">
        <form action="{{ route('aset.update', $aset->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="jenis_aset_id">Jenis Aset</label>
                <select id="jenis_aset_id" name="jenis_aset_id" required>
                    <option value="">Pilih Jenis Aset</option>
                    @foreach($jenisAset as $item)
                        <option value="{{ $item->id }}" @if($aset->jenis_aset_id == $item->id) selected @endif>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="nama_aset">Nama Aset</label>
                <input type="text" id="nama_aset" name="nama_aset" value="{{ $aset->nama_aset }}" required>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="{{ route('aset.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

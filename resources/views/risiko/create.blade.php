@extends('layouts.app')

@section('title', '➕ Daftar Risiko Baru - Sistem Pengurusan Risiko Kuantum')

@section('content')

    <div style="max-width: 900px;">
        <div style="margin-bottom: 2rem;">
            <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">➕ Daftar Risiko Baru</h1>
            <p style="color: #888; font-size: 0.95rem;">Isikan maklumat risiko yang ingin didaftarkan</p>
        </div>

        <div class="card">
            <form action="{{ route('agensi.risiko.store') }}" method="POST">
                @csrf

                <h3 style="margin-bottom: 1.5rem; color: #2c3e50; padding-bottom: 1rem; border-bottom: 2px solid #e8eef5;">
                    📍 Pilihan Aset dan Kategori Risiko
                </h3>

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div class="form-group">
                        <label for="aset_id">🏢 Aset <span style="color: #e74c3c;">*</span></label>
                        <select id="aset_id" name="aset_id" required
                            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">
                            <option value="">-- Pilih Aset --</option>
                            @foreach ($asets as $item)
                                <option value="{{ $item->id }}" @if (old('aset_id') == $item->id) selected @endif>
                                    🏷️ {{ $item->nama_aset }} ({{ $item->jenis_aset->nama ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('aset_id')
                            <span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kategori_risiko_id">📋 Kategori Risiko <span style="color: #e74c3c;">*</span></label>
                        <select id="kategori_risiko_id" name="kategori_risiko_id" required onchange="loadSubKategori()"
                            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoriRisiko as $item)
                                <option value="{{ $item->id }}" @if (old('kategori_risiko_id') == $item->id) selected @endif>
                                    📌 {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_risiko_id')
                            <span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="sub_kategori_risiko_id">📍 Sub Kategori Risiko <span
                                style="color: #e74c3c;">*</span></label>
                        <select id="sub_kategori_risiko_id" name="sub_kategori_risiko_id" required onchange="loadRisiko()"
                            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">
                            <option value="">-- Pilih Sub Kategori --</option>
                        </select>
                        @error('sub_kategori_risiko_id')
                            <span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="risiko_id">⚠️ Risiko <span style="color: #e74c3c;">*</span></label>
                        <select id="risiko_id" name="risiko_id" required
                            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">
                            <option value="">-- Pilih Risiko --</option>
                        </select>
                        @error('risiko_id')
                            <span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kategori_punca_risiko_id">🔍 Kategori Punca Risiko <span
                                style="color: #e74c3c;">*</span></label>
                        <select id="kategori_punca_risiko_id" name="kategori_punca_risiko_id" required
                            onchange="loadPuncaRisiko()"
                            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">
                            <option value="">-- Pilih Kategori Punca --</option>
                            @foreach ($kategoriPuncaRisiko as $item)
                                <option value="{{ $item->id }}" @if (old('kategori_punca_risiko_id') == $item->id) selected @endif>
                                    🎯 {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_punca_risiko_id')
                            <span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="punca_risiko_id">🎯 Punca Risiko <span style="color: #e74c3c;">*</span></label>
                        <select id="punca_risiko_id" name="punca_risiko_id" required
                            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">
                            <option value="">-- Pilih Punca Risiko --</option>
                        </select>
                        @error('punca_risiko_id')
                            <span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <h3
                    style="margin-bottom: 1.5rem; color: #2c3e50; padding-bottom: 1rem; border-bottom: 2px solid #e8eef5; margin-top: 2rem;">
                    📊 Parameter Risiko
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                    <div class="form-group">
                        <label for="impak">🔴 Impak (1-5) <span style="color: #e74c3c;">*</span></label>
                        <input type="number" id="impak" name="impak" min="1" max="5"
                            value="{{ old('impak', 1) }}" required
                            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">
                        <small style="color: #888; display: block; margin-top: 0.25rem;">1 = Rendah, 5 = Sangat
                            Tinggi</small>
                        @error('impak')
                            <span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kebarangkalian">📈 Kebarangkalian (1-5) <span style="color: #e74c3c;">*</span></label>
                        <input type="number" id="kebarangkalian" name="kebarangkalian" min="1" max="5"
                            value="{{ old('kebarangkalian', 1) }}" required
                            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">
                        <small style="color: #888; display: block; margin-top: 0.25rem;">1 = Mustahil, 5 = Pasti
                            Terjadi</small>
                        @error('kebarangkalian')
                            <span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <h3
                    style="margin-bottom: 1.5rem; color: #2c3e50; padding-bottom: 1rem; border-bottom: 2px solid #e8eef5; margin-top: 2rem;">
                    🛡️ Kawalan dan Mitigasi
                </h3>

                <div style="margin-bottom: 2rem;">
                    <div class="form-group">
                        <label for="kawalan_sediada">🛡️ Kawalan Sediada <span style="color: #e74c3c;">*</span></label>
                        <textarea id="kawalan_sediada" name="kawalan_sediada" required placeholder="Terangkan kawalan yang telah dilakukan..."
                            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px; min-height: 100px;">{{ old('kawalan_sediada') }}</textarea>
                        @error('kawalan_sediada')
                            <span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="pelan_mitigasi">📋 Pelan Mitigasi <span style="color: #e74c3c;">*</span></label>
                        <textarea id="pelan_mitigasi" name="pelan_mitigasi" required placeholder="Terangkan pelan mitigasi risiko..."
                            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px; min-height: 100px;">{{ old('pelan_mitigasi') }}</textarea>
                        @error('pelan_mitigasi')
                            <span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="pemilik_risiko">👤 Pemilik Risiko <span style="color: #e74c3c;">*</span></label>
                        <input type="text" id="pemilik_risiko" name="pemilik_risiko"
                            placeholder="Nama pemilik/pengemudi risiko..." value="{{ old('pemilik_risiko') }}" required
                            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d5d8dc; border-radius: 6px;">
                        @error('pemilik_risiko')
                            <span style="color: #e74c3c; font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e8eef5;">
                    <button type="submit" class="btn btn-success" style="padding: 0.75rem 2rem; font-weight: 600;">✅
                        Daftar Risiko</button>
                    <a href="{{ route('agensi.risiko.index') }}" class="btn btn-secondary"
                        style="padding: 0.75rem 2rem;">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>

    {{-- <script>
function loadSubKategori() {
    const kategoriId = document.getElementById('kategori_risiko_id').value;
    const subKategoriSelect = document.getElementById('sub_kategori_risiko_id');
    const risikoSelect = document.getElementById('risiko_id');

    // Reset dependents
    subKategoriSelect.innerHTML = '<option value="">-- Pilih Sub Kategori --</option>';
    risikoSelect.innerHTML = '<option value="">-- Pilih Risiko --</option>';

    if (!kategoriId) return;

    fetch(`{{ route('agensi.api.sub-kategori') }}?kategori_risiko_id=${kategoriId}`)
        .then(response => response.json())
        .then(data => {
            data.forEach(item => {
                let option = document.createElement('option');
                option.value = item.id;
                option.textContent = `📍 ${item.nama}`;
                subKategoriSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error:', error));
}

function loadRisiko() {
    const subKategoriId = document.getElementById('sub_kategori_risiko_id').value;
    const risikoSelect = document.getElementById('risiko_id');

    risikoSelect.innerHTML = '<option value="">-- Pilih Risiko --</option>';
    if (!subKategoriId) return;

    // Corrected to agensi.api.risiko
    fetch(`{{ route('agensi.api.risiko') }}?sub_kategori_risiko_id=${subKategoriId}`)
        .then(response => response.json())
        .then(data => {
            data.forEach(item => {
                let option = document.createElement('option');
                option.value = item.id;
                option.textContent = `⚠️ ${item.nama}`;
                risikoSelect.appendChild(option);
            });
        });
}

function loadPuncaRisiko() {
    const kategoriPuncaId = document.getElementById('kategori_punca_risiko_id').value;
    const puncaRisikoSelect = document.getElementById('punca_risiko_id');

    puncaRisikoSelect.innerHTML = '<option value="">-- Pilih Punca Risiko --</option>';
    if (!kategoriPuncaId) return;

    // Corrected to agensi.api.punca
    fetch(`{{ route('agensi.api.punca') }}?kategori_punca_risiko_id=${kategoriPuncaId}`)
        .then(response => response.json())
        .then(data => {
            data.forEach(item => {
                let option = document.createElement('option');
                option.value = item.id;
                option.textContent = `🎯 ${item.nama}`;
                puncaRisikoSelect.appendChild(option);
            });
        });
}
</script> --}}

    <script>
        function loadSubKategori() {
            const kategoriId = document.getElementById('kategori_risiko_id').value;
            const subKategoriSelect = document.getElementById('sub_kategori_risiko_id');
            const risikoSelect = document.getElementById('risiko_id');

            subKategoriSelect.innerHTML = '<option value="">-- Loading... --</option>';

            if (!kategoriId) {
                subKategoriSelect.innerHTML = '<option value="">-- Pilih Sub Kategori --</option>';
                return;
            }

            fetch(`{{ route('agensi.api.sub-kategori') }}?kategori_risiko_id=${kategoriId}`)
                .then(response => response.json())
                .then(data => {
                    subKategoriSelect.innerHTML = '<option value="">-- Pilih Sub Kategori --</option>';
                    data.forEach(item => {
                        let option = document.createElement('option');
                        option.value = item.id;
                        option.textContent = `📍 ${item.nama}`;
                        subKategoriSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error fetching sub-kategori:', error));
        }

        function loadRisiko() {
            const subKategoriId = document.getElementById('sub_kategori_risiko_id').value;
            const risikoSelect = document.getElementById('risiko_id');

            risikoSelect.innerHTML = '<option value="">-- Loading... --</option>';

            if (!subKategoriId) {
                risikoSelect.innerHTML = '<option value="">-- Pilih Risiko --</option>';
                return;
            }

            fetch(`{{ route('agensi.api.risiko') }}?sub_kategori_risiko_id=${subKategoriId}`)
                .then(response => response.json())
                .then(data => {
                    risikoSelect.innerHTML = '<option value="">-- Pilih Risiko --</option>';
                    data.forEach(item => {
                        let option = document.createElement('option');
                        option.value = item.id;
                        option.textContent = `⚠️ ${item.nama}`;
                        risikoSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error fetching risiko:', error));
        }

        function loadPuncaRisiko() {
            const kategoriPuncaId = document.getElementById('kategori_punca_risiko_id').value;
            const puncaRisikoSelect = document.getElementById('punca_risiko_id');

            puncaRisikoSelect.innerHTML = '<option value="">-- Loading... --</option>';

            if (!kategoriPuncaId) {
                puncaRisikoSelect.innerHTML = '<option value="">-- Pilih Punca Risiko --</option>';
                return;
            }

            fetch(`{{ route('agensi.api.punca') }}?kategori_punca_risiko_id=${kategoriPuncaId}`)
                .then(response => response.json())
                .then(data => {
                    puncaRisikoSelect.innerHTML = '<option value="">-- Pilih Punca Risiko --</option>';
                    data.forEach(item => {
                        let option = document.createElement('option');
                        option.value = item.id;
                        option.textContent = `🎯 ${item.nama}`;
                        puncaRisikoSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error fetching punca:', error));
        }
    </script>

@endsection

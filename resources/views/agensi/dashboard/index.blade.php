@extends('layouts.app')

@section('title', '📊 Dashboard Agensi - Sistem Pengurusan Risiko Kuantum')

@section('content')

<div style="background: white; padding: 2rem; border-radius: 12px; border: 1px solid #e8eef5; margin-bottom: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
    <div style="display: flex; align-items: center; gap: 1.5rem;">
        <div style="background: #f0f5fa; width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
            🏢
        </div>
        <div>
            <h1 style="font-size: 1.8rem; margin: 0; color: #2c3e50;">{{ Auth::user()->agensi->nama_agensi ?? 'Nama Agensi Tidak Ditetapkan' }}</h1>
            <p style="color: #666; margin: 0.2rem 0 0 0;">Selamat datang kembali, <strong>{{ Auth::user()->nama }}</strong>. Berikut adalah ringkasan profil risiko agensi anda.</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
    <a href="{{ route('agensi.risiko.create') }}" class="btn btn-primary" style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 1rem; text-align: center; border-radius: 8px;">
        ➕ Daftar Risiko Baru
    </a>
    <a href="{{ route('agensi.aset.create') }}" class="btn btn-success" style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 1rem; text-align: center; border-radius: 8px;">
        ➕ Tambah Aset Baru
    </a>
    <a href="{{ route('agensi.risiko.laporan') }}" class="btn btn-secondary" style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 1rem; text-align: center; border-radius: 8px;">
        📊 Laporan Risiko
    </a>
</div>

<div class="stats">
    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3>🏢 Total Aset</h3>
                <div class="number">{{ $stats['total_aset'] }}</div>
            </div>
            <div style="font-size: 2.5rem;">📦</div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3>📝 Total Risiko</h3>
                <div class="number">{{ $stats['total_risiko'] }}</div>
            </div>
            <div style="font-size: 2.5rem;">📋</div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #e74c3c;">🔴 Risiko Tinggi</h3>
                <div class="number" style="color: #e74c3c;">{{ $stats['risiko_tinggi'] }}</div>
            </div>
            <div style="font-size: 2.5rem;">⚠️</div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #f39c12;">🟡 Risiko Sederhana</h3>
                <div class="number" style="color: #f39c12;">{{ $stats['risiko_sedang'] }}</div>
            </div>
            <div style="font-size: 2.5rem;">⚖️</div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
    <div class="card">
        <h3>📊 Taburan Tahap Risiko</h3>
        <div style="height: 300px;">
            <canvas id="riskStatusChart"></canvas>
        </div>
    </div>

    <div class="card">
        <h3>🏢 Pecahan Jenis Aset</h3>
        <div style="height: 300px;">
            <canvas id="assetTypeChart"></canvas>
        </div>
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="margin: 0;">📋 Risiko Terbaru Agensi Anda</h3>
        <a href="{{ route('agensi.risiko.index') }}" style="font-size: 0.85rem; color: #4361ee; text-decoration: none;">Lihat Semua Risiko Agensi →</a>
    </div>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 2px solid #f0f5fa;">
                <th style="padding: 1rem 0.5rem;">🆔 ID</th>
                <th style="padding: 1rem 0.5rem;">🏷️ Risiko Spesifik</th>
                <th style="padding: 1rem 0.5rem;">🎯 Tahap</th>
                <th style="padding: 1rem 0.5rem;">📅 Tarikh Daftar</th>
                <th style="padding: 1rem 0.5rem;">⚙️ Tindakan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentRisikos as $risiko)
            <tr style="border-bottom: 1px solid #f0f5fa;">
                <td style="padding: 1rem 0.5rem;">#{{ $risiko->id }}</td>
                {{-- Only showing risk name because the Agency is implied --}}
                <td style="padding: 1rem 0.5rem;"><strong>{{ $risiko->risiko->nama ?? 'N/A' }}</strong></td>
                <td style="padding: 1rem 0.5rem;">
                    @php
                        $levels = [
                            'Sangat Rendah' => 'badge-success',
                            'Rendah' => 'badge-info',
                            'Sederhana' => 'badge-warning',
                            'Tinggi' => 'badge-danger',
                            'Sangat Tinggi' => 'badge-danger'
                        ];
                        $class = $levels[$risiko->tahap_risiko] ?? 'badge-info';
                    @endphp
                    <span class="badge {{ $class }}">{{ $risiko->tahap_risiko }}</span>
                </td>
                <td style="padding: 1rem 0.5rem;">{{ $risiko->created_at->format('d/m/Y') }}</td>
                <td style="padding: 1rem 0.5rem;">
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('agensi.risiko.show', $risiko) }}" class="btn btn-sm btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">👁️ Lihat</a>
                        <a href="{{ route('agensi.risiko.edit', $risiko) }}" class="btn btn-sm btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">✏️ Edit</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 2rem; color: #999;">ℹ️ Tiada rekod risiko ditemui untuk agensi anda.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Risk Status Chart (Pie) ---
        const riskStatusCtx = document.getElementById('riskStatusChart').getContext('2d');
        new Chart(riskStatusCtx, {
            type: 'pie',
            data: {
                labels: ['Sangat Rendah', 'Rendah', 'Sederhana', 'Tinggi', 'Sangat Tinggi'],
                datasets: [{
                    data: @json($riskData),
                    backgroundColor: ['#27ae60', '#3498db', '#f39c12', '#e67e22', '#e74c3c'],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // --- Asset Type Chart (Bar) ---
        const assetTypeCtx = document.getElementById('assetTypeChart').getContext('2d');
        const assetLabels = @json($assetDistribution->pluck('nama'));
        const assetCounts = @json($assetDistribution->pluck('total'));

        new Chart(assetTypeCtx, {
            type: 'bar',
            data: {
                labels: assetLabels,
                datasets: [{
                    label: 'Bilangan Aset',
                    data: assetCounts,
                    backgroundColor: '#4361ee',
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { beginAtZero: true, grid: { display: false } },
                    y: { grid: { display: false } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>

@endsection

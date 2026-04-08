@extends('layouts.app')

@section('title', '📊 Dashboard Admin - Sistem Pengurusan Risiko Kuantum')

@section('content')

    <div
        style="background: white; padding: 2rem; border-radius: 12px; border-bottom: 3px solid #2563eb; margin-bottom: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <div
                style="background: #dbeafe; width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                🛡️
            </div>
            <div>
                <h1 style="font-size: 1.8rem; margin: 0; color: #2563eb; font-weight: 700;">📊 Dashboard Pentadbir (Admin)</h1>
                <p style="color: #4b5563; margin: 0.2rem 0 0 0; font-size: 0.95rem;">Selamat datang, <strong>{{ Auth::user()->nama }}</strong>.
                    Memantau status risiko merentasi semua agensi.</p>
            </div>
        </div>
    </div>

    {{-- Update: Stats in 2x2 Grid --}}
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
        <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #2563eb; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0 0 0.5rem 0; color: #4b5563; font-size: 0.9rem; font-weight: 600;">🏢 TOTAL AGENSI</h3>
                    <div style="font-size: 2rem; font-weight: 700; color: #2563eb;">{{ $stats['total_agensi'] }}</div>
                </div>
                <div style="font-size: 2.5rem;">🏢</div>
            </div>
        </div>

        <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #2563eb; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0 0 0.5rem 0; color: #4b5563; font-size: 0.9rem; font-weight: 600;">📝 TOTAL RISIKO</h3>
                    <div style="font-size: 2rem; font-weight: 700; color: #2563eb;">{{ $stats['total_risiko'] }}</div>
                </div>
                <div style="font-size: 2.5rem;">📋</div>
            </div>
        </div>

        <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #dc2626; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0 0 0.5rem 0; color: #4b5563; font-size: 0.9rem; font-weight: 600;">🔴 RISIKO TINGGI</h3>
                    <div style="font-size: 2rem; font-weight: 700; color: #dc2626;">{{ $stats['risiko_tinggi'] }}</div>
                </div>
                <div style="font-size: 2.5rem;">⚠️</div>
            </div>
        </div>

        <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #7c3aed; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0 0 0.5rem 0; color: #4b5563; font-size: 0.9rem; font-weight: 600;">🟡 RISIKO SEDERHANA</h3>
                    <div style="font-size: 2rem; font-weight: 700; color: #7c3aed;">{{ $stats['risiko_sedang'] }}</div>
                </div>
                <div style="font-size: 2.5rem;">⚖️</div>
            </div>
        </div>
    </div>

    {{-- Update: Charts in 1x1 (Stacked) Grid --}}
    <div style="display: grid; grid-template-columns: 1fr; gap: 2rem; margin-bottom: 2rem;">
        <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <h3 style="margin: 0 0 1.5rem 0; color: #2563eb; font-weight: 700;">📊 Taburan Tahap Risiko (Keseluruhan)</h3>
            <div style="height: 300px;">
                <canvas id="riskLevelChart"></canvas>
            </div>
        </div>

        <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <h3 style="margin: 0 0 1.5rem 0; color: #2563eb; font-weight: 700;">🏢 Statistik Risiko Mengikut Agensi</h3>
            <div style="height: 400px;">
                <canvas id="riskByAgencyChart"></canvas>
            </div>
        </div>
    </div>

    <div style="background: white; padding: 2rem; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="margin: 0; color: #2563eb; font-weight: 700;">📋 Pendaftaran Risiko Terkini</h3>
            <a href="{{ route('admin.risiko.index') }}"
                style="font-size: 0.85rem; color: #2563eb; text-decoration: none; font-weight: 600;">Lihat Semua →</a>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #2563eb; background: #f3f4f6;">
                        <th style="padding: 1rem 0.5rem; color: #2563eb; font-weight: 700; font-size: 0.9rem;">🆔 ID</th>
                        <th style="padding: 1rem 0.5rem; color: #2563eb; font-weight: 700; font-size: 0.9rem;">🏷️ NAMA RISIKO</th>
                        <th style="padding: 1rem 0.5rem; color: #2563eb; font-weight: 700; font-size: 0.9rem;">🏢 AGENSI</th>
                        <th style="padding: 1rem 0.5rem; color: #2563eb; font-weight: 700; font-size: 0.9rem;">🎯 TAHAP</th>
                        <th style="padding: 1rem 0.5rem; color: #2563eb; font-weight: 700; font-size: 0.9rem;">📅 TARIKH</th>
                        <th style="padding: 1rem 0.5rem; color: #2563eb; font-weight: 700; font-size: 0.9rem;">⚙️ TINDAKAN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentRisikos as $risiko)
                        <tr style="border-bottom: 1px solid #e5e7eb; transition: background 0.2s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                            <td style="padding: 1rem 0.5rem; color: #374151;">#{{ $risiko->id }}</td>
                            <td style="padding: 1rem 0.5rem; color: #374151; font-weight: 500;">{{ $risiko->risiko->nama ?? 'N/A' }}</td>
                            {{-- FETCHING AGENCY NAME FROM RELATIONSHIP --}}
                            <td style="padding: 1rem 0.5rem; color: #4b5563;">{{ $risiko->agensi->nama_agensi ?? 'N/A' }}</td>
                            <td style="padding: 1rem 0.5rem;">
                                @php
                                    $levels = [
                                        'Sangat Rendah' => ['bg' => '#dcfce7', 'text' => '#166534'],
                                        'Rendah' => ['bg' => '#dbeafe', 'text' => '#0c4a6e'],
                                        'Sederhana' => ['bg' => '#ede9fe', 'text' => '#5b21b6'],
                                        'Tinggi' => ['bg' => '#ffedd5', 'text' => '#92400e'],
                                        'Sangat Tinggi' => ['bg' => '#fee2e2', 'text' => '#991b1b'],
                                    ];
                                    $colors = $levels[$risiko->tahap_risiko] ?? ['bg' => '#dbeafe', 'text' => '#0c4a6e'];
                                @endphp
                                <span style="display: inline-block; padding: 0.4rem 0.8rem; border-radius: 4px; font-weight: 600; font-size: 0.85rem; background: {{ $colors['bg'] }}; color: {{ $colors['text'] }};">{{ $risiko->tahap_risiko }}</span>
                            </td>
                            <td style="padding: 1rem 0.5rem; color: #4b5563;">{{ $risiko->created_at->format('d/m/Y') }}</td>
                            <td style="padding: 1rem 0.5rem; text-align: center;">
                                <a href="{{ route('admin.risiko.show', $risiko) }}" style="display: inline-block; padding: 0.4rem 0.8rem; border-radius: 4px; background: #2563eb; color: white; text-decoration: none; font-size: 0.75rem; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">👁️ Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem; color: #4b5563;">ℹ️ Tiada data risiko dalam sistem.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Risk Level Doughnut Chart ---
            const riskLevelCtx = document.getElementById('riskLevelChart').getContext('2d');
            new Chart(riskLevelCtx, {
                type: 'doughnut',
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
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // --- Risk by Agency Bar Chart ---
            const riskByAgencyCtx = document.getElementById('riskByAgencyChart').getContext('2d');

            // Extract the labels and counts from the PHP variable
            const agencyData = @json($agencyDistribution);
            const agencyLabels = agencyData.map(item => item.nama);
            const agencyCounts = agencyData.map(item => item.total_risiko);

            new Chart(riskByAgencyCtx, {
                type: 'bar',
                data: {
                    labels: agencyLabels,
                    datasets: [{
                        label: 'Jumlah Risiko',
                        data: agencyCounts,
                        backgroundColor: '#4361ee',
                        borderRadius: 4
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }, // Useful if you have small numbers
                            grid: {
                                color: '#f0f5fa'
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>

@endsection

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Risiko - {{ $daftarRisiko->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            padding: 40px;
            background: white;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .content {
            margin-top: 30px;
        }

        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }

        .section h2 {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 15px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-item {
            break-inside: avoid;
        }

        .info-label {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .info-value {
            color: #555;
            word-wrap: break-word;
            line-height: 1.5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #f5f5f5;
            font-weight: bold;
            color: #2c3e50;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-danger {
            background-color: #fadbd8;
            color: #922b21;
        }

        .badge-warning {
            background-color: #fdeae6;
            color: #a54021;
        }

        .badge-info {
            background-color: #d6eaf8;
            color: #1a4d7f;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            color: #999;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }

        .score-box {
            background-color: #ecf0f1;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
        }

        .score-value {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin: 10px 0;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>📄 Laporan Risiko Terperinci</h1>
        <p>Sistem Pengurusan Risiko Kuantum</p>
        <p style="margin-top: 10px; font-size: 12px;">ID Risiko: {{ $daftarRisiko->id }} | Tarikh: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="content">
        <!-- Maklumat Asas -->
        <div class="section">
            <h2>📋 Maklumat Asas</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">🏢 Agensi</div>
                    <div class="info-value">{{ $daftarRisiko->agensi->nama_agensi ?? 'N/A' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">🏷️ Aset</div>
                    <div class="info-value">{{ $daftarRisiko->aset->nama_aset ?? 'N/A' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">⚠️ Risiko</div>
                    <div class="info-value">{{ $daftarRisiko->risiko->nama ?? 'N/A' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">📑 Jenis Risiko</div>
                    <div class="info-value">{{ $daftarRisiko->kategoriRisiko->nama ?? 'N/A' }}</div>
                </div>
            </div>
        </div>

        <!-- Penilaian Risiko -->
        <div class="section">
            <h2>📊 Penilaian Risiko</h2>
            <div class="score-box">
                <table style="margin: 0;">
                    <tr>
                        <td><strong>Impak</strong></td>
                        <td><strong>Kebarangkalian</strong></td>
                        <td><strong>Skor Risiko</strong></td>
                        <td><strong>Tahap Risiko</strong></td>
                    </tr>
                    <tr>
                        <td>{{ $daftarRisiko->impak }} / 5</td>
                        <td>{{ $daftarRisiko->kebarangkalian }} / 5</td>
                        <td>{{ $daftarRisiko->skor_risiko }}</td>
                        <td>
                            <span class="badge {{ 'badge-' . ($daftarRisiko->tahap_risiko == 'Sangat Tinggi' ? 'danger' : ($daftarRisiko->tahap_risiko == 'Tinggi' ? 'warning' : 'info')) }}">
                                {{ $daftarRisiko->tahap_risiko }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Kawalan & Mitigasi -->
        <div class="section">
            <h2>🛡️ Kawalan & Rancangan Mitigasi</h2>
            <div class="info-item" style="margin-bottom: 20px;">
                <div class="info-label">Kawalan Sedia Ada</div>
                <div class="info-value">{{ $daftarRisiko->kawalan_sediada }}</div>
            </div>
            <div class="info-item" style="margin-bottom: 20px;">
                <div class="info-label">Rancangan Mitigasi</div>
                <div class="info-value">{{ $daftarRisiko->pelan_mitigasi }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">👤 Pemilik Risiko</div>
                <div class="info-value">{{ $daftarRisiko->pemilik_risiko }}</div>
            </div>
        </div>

        <!-- Tarikh -->
        <div class="section">
            <h2>📅 Maklumat Tarikh</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Tarikh Didaftar</div>
                    <div class="info-value">{{ $daftarRisiko->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tarikh Dikemas Kini</div>
                    <div class="info-value">{{ $daftarRisiko->updated_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Dokumen ini dihasilkan secara automatik oleh Sistem Pengurusan Risiko Kuantum</p>
        <p style="margin-top: 10px;">© {{ now()->year }} Semua Hak Terpelihara</p>
    </div>

    <script>
        // Auto trigger print dialog when page loads
        window.print();
    </script>
</body>

</html>

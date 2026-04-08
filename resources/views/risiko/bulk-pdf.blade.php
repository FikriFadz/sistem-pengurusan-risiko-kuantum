<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Top 10 Risiko Tertinggi</title>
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
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #2563eb;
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
            font-size: 18px;
            color: #2563eb;
            margin-bottom: 15px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            font-size: 13px;
        }

        table th {
            background-color: #2563eb;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        table tr:nth-child(even) {
            background-color: #f9fafb;
        }

        table tr:hover {
            background-color: #f3f4f6;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            text-align: center;
            width: 100%;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .badge-warning {
            background-color: #ffedd5;
            color: #92400e;
        }

        .badge-info {
            background-color: #ede9fe;
            color: #5b21b6;
        }

        .score-high {
            font-weight: bold;
            color: #dc2626;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            color: #999;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-box {
            background: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            border-left: 4px solid #2563eb;
        }

        .stat-label {
            font-size: 12px;
            color: #666;
            font-weight: 600;
        }

        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin-top: 5px;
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
        <h1>📊 Laporan Top 10 Risiko Tertinggi</h1>
        <p>Sistem Pengurusan Risiko Kuantum</p>
        <p style="margin-top: 10px; font-size: 12px;">Tarikh: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="content">
        <!-- Stats Summary -->
        @if($risikos->count() > 0)
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-label">TOTAL RISIKO</div>
                    <div class="stat-value">{{ $risikos->count() }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">SANGAT TINGGI</div>
                    <div class="stat-value">{{ $risikos->where('tahap_risiko', 'Sangat Tinggi')->count() }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">TINGGI</div>
                    <div class="stat-value">{{ $risikos->where('tahap_risiko', 'Tinggi')->count() }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">RATA-RATA SKOR</div>
                    <div class="stat-value">{{ round($risikos->avg('skor_risiko'), 1) }}</div>
                </div>
            </div>
        @endif

        <!-- Table -->
        <div class="section">
            <h2>📋 Senarai Risiko</h2>
            @if($risikos->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 20%;">Agensi</th>
                            <th style="width: 20%;">Aset</th>
                            <th style="width: 20%;">Risiko</th>
                            <th style="width: 8%; text-align: center;">Impak</th>
                            <th style="width: 8%; text-align: center;">Kemungkinan</th>
                            <th style="width: 8%; text-align: center;">Skor</th>
                            <th style="width: 11%; text-align: center;">Tahap</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($risikos as $index => $risiko)
                            <tr>
                                <td style="text-align: center;">{{ $index + 1 }}</td>
                                <td>{{ $risiko->agensi->nama_agensi ?? '-' }}</td>
                                <td>{{ $risiko->aset->nama_aset ?? '-' }}</td>
                                <td>{{ $risiko->risiko->nama ?? '-' }}</td>
                                <td style="text-align: center;">{{ $risiko->impak }}/5</td>
                                <td style="text-align: center;">{{ $risiko->kebarangkalian }}/5</td>
                                <td style="text-align: center;">
                                    <span class="score-high">{{ $risiko->skor_risiko }}</span>
                                </td>
                                <td>
                                    <span class="badge {{
                                        $risiko->tahap_risiko == 'Sangat Tinggi' ? 'badge-danger' :
                                        ($risiko->tahap_risiko == 'Tinggi' ? 'badge-warning' : 'badge-info')
                                    }}">
                                        {{ $risiko->tahap_risiko }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="text-align: center; color: #999; padding: 20px;">Tiada risiko dengan tahap tinggi atau sangat tinggi.</p>
            @endif
        </div>

        <!-- Control Details -->
        @if($risikos->count() > 0)
            <div class="section" style="page-break-before: always;">
                <h2>🛡️ Kawalan & Rancangan Mitigasi</h2>
                @foreach($risikos as $index => $risiko)
                    <div style="margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #e5e7eb;">
                        <p style="margin-bottom: 8px;"><strong>{{ $index + 1 }}. {{ $risiko->risiko->nama ?? 'N/A' }} ({{ $risiko->agensi->nama_agensi ?? 'N/A' }})</strong></p>
                        <p style="margin-bottom: 8px; font-size: 12px;"><strong>Kawalan Sedia Ada:</strong> {{ $risiko->kawalan_sediada }}</p>
                        <p style="margin-bottom: 8px; font-size: 12px;"><strong>Rancangan Mitigasi:</strong> {{ $risiko->pelan_mitigasi }}</p>
                        <p style="font-size: 12px;"><strong>Pemilik Risiko:</strong> {{ $risiko->pemilik_risiko }}</p>
                    </div>
                @endforeach
            </div>
        @endif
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

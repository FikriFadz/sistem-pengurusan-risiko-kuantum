<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        .header {
            background-color: #d9534f;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
        }
        .content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .high-risk {
            background-color: #ffe6e6;
        }
        .button {
            display: inline-block;
            background-color: #d9534f;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚠️ Notifikasi Penting</h1>
            <p>Risk Berkategori Tinggi Telah Didaftar</p>
        </div>

        <div class="content">
            <p>Seorang agensi telah mendaftar satu risk dengan kategori <strong class="high-risk">{{ $riskLevel }}</strong>.</p>

            <h3>Maklumat Risk:</h3>
            <table>
                <tr>
                    <th>Perkara</th>
                    <th>Nilai</th>
                </tr>
                <tr>
                    <td><strong>Nama Risk</strong></td>
                    <td>{{ $riskName }}</td>
                </tr>
                <tr>
                    <td><strong>Agensi</strong></td>
                    <td>{{ $agensiName }}</td>
                </tr>
                <tr class="high-risk">
                    <td><strong>Kategori Risk</strong></td>
                    <td><strong>{{ $riskLevel }}</strong></td>
                </tr>
                <tr class="high-risk">
                    <td><strong>Skor Risk</strong></td>
                    <td><strong>{{ $riskScore }}</strong></td>
                </tr>
                <tr>
                    <td><strong>Impak</strong></td>
                    <td>{{ $impak }}/5</td>
                </tr>
                <tr>
                    <td><strong>Kebarangkalian</strong></td>
                    <td>{{ $kebarangkalian }}/5</td>
                </tr>
                <tr>
                    <td><strong>Aset</strong></td>
                    <td>{{ $assetName }}</td>
                </tr>
                <tr>
                    <td><strong>Pemilik Risk</strong></td>
                    <td>{{ $pemilikRisiko }}</td>
                </tr>
            </table>

            <h3>Tindakan Diperlukan:</h3>
            <p>Sila semak risk ini dengan terperinci dalam sistem dan ambil tindakan yang sesuai:</p>

            <p>
                <a href="{{ config('app.url') }}/admin/risiko/{{ $daftarRisikoId }}" class="button">Lihat Risk Ini</a>
            </p>

            <h3>Pengelasan Risk:</h3>
            <ul>
                <li><strong>Sangat Tinggi (Very High):</strong> Skor ≥ 16</li>
                <li><strong>Tinggi (High):</strong> Skor ≥ 12</li>
                <li><strong>Sederhana (Medium):</strong> Skor ≥ 8</li>
                <li><strong>Rendah (Low):</strong> Skor ≥ 4</li>
                <li><strong>Sangat Rendah (Very Low):</strong> Skor < 4</li>
            </ul>

            <p><strong>Catatan:</strong> Sila pastikan langkah-langkah mitigasi yang sesuai diambil untuk mengurangkan risiko ini.</p>
        </div>

        <div class="footer">
            <p>Sistem Pengurusan Risiko Kuantum</p>
            <p>Copyright &copy; {{ date('Y') }}. Semua hak terpelihara.</p>
        </div>
    </div>
</body>
</html>

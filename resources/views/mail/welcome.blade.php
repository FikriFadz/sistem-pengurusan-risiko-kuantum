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
            background-color: #2c5aa0;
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
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
        .button {
            display: inline-block;
            background-color: #2c5aa0;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Selamat Datang!</h1>
            <p>Sistem Pengurusan Risiko Kuantum</p>
        </div>

        <div class="content">
            <p>Terima kasih telah mendaftar, <strong>{{ $userName }}</strong>.</p>

            <p>Kami dengan rasa gembira menyambut Anda sebagai <strong>{{ ucfirst($userRole) }}</strong> di Sistem Pengurusan Risiko Kuantum (SPRK).</p>

            <h3>Maklumat Akaun Anda:</h3>
            <ul>
                <li><strong>Nama:</strong> {{ $userName }}</li>
                <li><strong>Email:</strong> {{ $userEmail }}</li>
                <li><strong>Peranan:</strong> {{ ucfirst($userRole) }}</li>
            </ul>

            <h3>Langkah Seterusnya:</h3>
            @if($userRole === 'agensi')
                <ol>
                    <li><strong>Lengkapkan Profil Agensi</strong> - Set lengkap maklumat agensi anda di dashboard</li>
                    <li><strong>Daftar Asset</strong> - Tambah asset yang akan diuruskan</li>
                    <li><strong>Daftar Risk</strong> - Mulai mendaftar dan menguruskan risiko untuk agensi anda</li>
                </ol>
            @else
                <ol>
                    <li><strong>Selamat Datang ke Dashboard Admin</strong> - Anda mempunyai akses penuh untuk memantau semua risk</li>
                    <li><strong>Monitor Risiko</strong> - Lihat semua risk yang didaftar oleh agensi</li>
                    <li><strong>Kelola Pengguna</strong> - Urus pengguna dan agensi dalam sistem</li>
                </ol>
            @endif

            <p>
                <a href="{{ config('app.url') }}/login" class="button">Log Masuk ke Sistem</a>
            </p>

            <hr>
            <p><strong>Sokongan:</strong></p>
            <p>Jika anda mempunyai sebarang soalan atau memerlukan bantuan, sila hubungi pasukan sokongan kami.</p>
        </div>

        <div class="footer">
            <p>Copyright &copy; {{ date('Y') }} Sistem Pengurusan Risiko Kuantum. Semua hak terpelihara.</p>
        </div>
    </div>
</body>
</html>

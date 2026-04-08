<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Pengurusan Risiko Kuantum</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-bg: #e8eef5;
            --text-main: #2d3436;
            --error-color: #e74c3c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--secondary-bg);
            color: var(--text-main);
            line-height: 1.6;
        }

        .register-body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .register-box {
            max-width: 650px;
            width: 100%;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            animation: slideUp 0.6s ease-out;
            border: 1px solid #edf2f7;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .register-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .register-header h2 {
            font-size: 2rem;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
        }

        .register-header p {
            color: #636e72;
            font-size: 0.95rem;
        }

        .section-title {
            color: var(--primary-color);
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #f0f4f8;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2d3436;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.85rem 1rem;
            background: white;
            border: 2px solid #e8eef5;
            border-radius: 8px;
            color: #333;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .error-msg {
            color: var(--error-color);
            font-size: 0.8rem;
            display: block;
            margin-top: 0.4rem;
        }

        .btn-register {
            width: 100%;
            padding: 1rem;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
            font-family: 'Poppins', sans-serif;
        }

        .btn-register:hover {
            background-color: #3046bc;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(67, 97, 238, 0.3);
        }

        .divider {
            margin: 2rem 0;
            border: none;
            border-top: 1px solid #e8eef5;
        }

        .login-link {
            text-align: center;
            color: #636e72;
            font-size: 0.95rem;
        }

        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .footer-text {
            text-align: center;
            margin-top: 2rem;
            color: #999;
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .register-box { padding: 1.5rem; }
            .register-header h2 { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

<div class="register-body">
    <div class="register-box">
        <div class="register-header">
            <h2>📝 Pendaftaran Agensi</h2>
            <p>Sertai Sistem Pengurusan Risiko Kuantum (QRMS)</p>
        </div>

        <form action="{{ route('pengguna.store') }}" method="POST">
            @csrf

            <div class="section-container">
                <h3 class="section-title">👤 Maklumat Pengguna</h3>

                <div class="form-group">
                    <label for="nama">Nama Profil</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Masukkan nama profil anda">
                    @error('nama') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="email">📧 Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="Masukkan email anda">
                    @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="password">🔑 Kata Laluan</label>
                    <input type="password" id="password" name="password" required placeholder="Masukkan kata laluan">
                    @error('password') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">✓ Sahkan Kata Laluan</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Sahkan kata laluan">
                </div>
            </div>

            <div class="section-container" style="margin-top: 2rem;">
                <h3 class="section-title">🏢 Maklumat Agensi</h3>

                <div class="form-group">
                    <label for="nama_agensi">Nama Agensi</label>
                    <input type="text" id="nama_agensi" name="nama_agensi" value="{{ old('nama_agensi') }}" required placeholder="Masukkan nama agensi">
                    @error('nama_agensi') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="no_tel_agensi">☎️ No. Telefon Agensi</label>
                    <input type="tel" id="no_tel_agensi" name="no_tel_agensi" value="{{ old('no_tel_agensi') }}" required placeholder="Contoh: 0312345678">
                    @error('no_tel_agensi') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="website">🌐 Website (Opsional)</label>
                    <input type="url" id="website" name="website" value="{{ old('website') }}" placeholder="https://www.agensi.gov.my">
                </div>

                <div class="form-group">
                    <label for="jenis_agensi">📂 Jenis Agensi</label>
                    <select id="jenis_agensi" name="jenis_agensi" required>
                        <option value="">-- Pilih Jenis Agensi --</option>
                        <option value="Kerajaan" {{ old('jenis_agensi') == 'Kerajaan' ? 'selected' : '' }}>Kerajaan</option>
                        <option value="Swasta" {{ old('jenis_agensi') == 'Swasta' ? 'selected' : '' }}>Swasta</option>
                        <option value="Pendidikan" {{ old('jenis_agensi') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                        <option value="Organisasi Bukan Profit" {{ old('jenis_agensi') == 'Organisasi Bukan Profit' ? 'selected' : '' }}>Organisasi Bukan Profit</option>
                    </select>
                    @error('jenis_agensi') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="section-container" style="margin-top: 2rem;">
                <h3 class="section-title">📞 Maklumat Pegawai Kontak</h3>

                <div class="form-group">
                    <label for="nama_pic">Nama Pegawai Kontak</label>
                    <input type="text" id="nama_pic" name="nama_pic" value="{{ old('nama_pic') }}" required placeholder="Masukkan nama penuh pegawai">
                    @error('nama_pic') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="notel_pic">☎️ No. Telefon Pegawai</label>
                    <input type="tel" id="notel_pic" name="notel_pic" value="{{ old('notel_pic') }}" required placeholder="Contoh: 0123456789">
                    @error('notel_pic') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="emel_pic">📧 Email Pegawai</label>
                    <input type="email" id="emel_pic" name="emel_pic" value="{{ old('emel_pic') }}" required placeholder="emel@agensi.gov.my">
                    @error('emel_pic') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="sektor_pic">🏷️ Sektor / Jabatan</label>
                    <input type="text" id="sektor_pic" name="sektor_pic" value="{{ old('sektor_pic') }}" required placeholder="Contoh: Bahagian IT">
                    @error('sektor_pic') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
            </div>

            <input type="hidden" name="peranan" value="agensi">

            <button type="submit" class="btn-register">✓ Daftar Sekarang</button>
        </form>

        <hr class="divider">

        <p class="login-link">
            Sudah mempunyai akaun? <a href="{{ route('login') }}">Log masuk di sini</a>
        </p>
    </div>

    <div class="footer-text">
        <p>&copy; 2025 Sistem Pengurusan Risiko Kuantum (QRMS). Semua hak terpelihara.</p>
    </div>
</div>

</body>
</html>

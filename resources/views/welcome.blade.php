<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - QRMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #e8eef5;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --dark-bg: #f8f9fa;
            --text-main: #2d3436;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--secondary-color);
            color: var(--text-main);
            line-height: 1.6;
        }

        /* Top Navigation */
        .navbar {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
        }

        /* Hero Section */
        .hero {
            padding: 5rem 2rem;
            text-align: center;
            background: white;
            border-bottom: 1px solid #dee2e6;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #1a1a1a;
        }

        .hero p {
            font-size: 1.1rem;
            color: #636e72;
            max-width: 700px;
            margin: 0 auto 2rem;
        }

        /* Dashboard-style Cards */
        .container {
            max-width: 1200px;
            margin: -3rem auto 4rem;
            padding: 0 1rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.2s;
            border: 1px solid #edf2f7;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: block;
        }

        .card h3 {
            margin-bottom: 0.75rem;
            color: var(--primary-color);
        }

        .card p {
            font-size: 0.9rem;
            color: #636e72;
        }

        /* Buttons */
        .btn {
            padding: 0.7rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: #3046bc;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline:hover {
            background-color: #f0f3ff;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 3rem;
            color: #888;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 1.8rem; }
            .container { margin-top: 2rem; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">
            📊 <span>QRMS</span>
        </div>
        <div class="nav-buttons">
            @auth
                <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('agensi.dashboard') }}" class="btn btn-primary">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">Log Masuk</a>
                <a href="{{ route('pengguna.daftar') }}" class="btn btn-primary">Daftar Agensi</a>
            @endauth
        </div>
    </nav>

    <header class="hero">
        <h1>Sistem Pengurusan Risiko Kuantum</h1>
        <p>Urus aset dan nilai risiko teknologi kuantum agensi anda dengan dashboard analitik yang komprehensif dan efisien.</p>
        @guest
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="{{ route('pengguna.daftar') }}" class="btn btn-primary" style="padding: 1rem 2.5rem;">Mula Sekarang</a>
            </div>
        @endguest
    </header>

    <main class="container">
        <div class="features-grid">
            <div class="card">
                <span class="card-icon">🏢</span>
                <h3>Pengurusan Aset</h3>
                <p>Daftar dan pantau semua aset teknologi informasi dan fizikal agensi anda dalam satu pangkalan data berpusat.</p>
            </div>

            <div class="card">
                <span class="card-icon">🔴</span>
                <h3>Penilaian Risiko</h3>
                <p>Kenalpasti tahap ancaman kuantum dengan matriks risiko yang dinamik: Sangat Rendah sehingga Sangat Tinggi.</p>
            </div>

            <div class="card">
                <span class="card-icon">📊</span>
                <h3>Analitik Visual</h3>
                <p>Lihat statistik agensi secara visual melalui carta pai dan bar untuk memudahkan proses membuat keputusan.</p>
            </div>

            <div class="card">
                <span class="card-icon">📋</span>
                <h3>Laporan Komprehensif</h3>
                <p>Jana laporan risiko terperinci untuk tujuan audit dan perancangan mitigasi masa hadapan agensi.</p>
            </div>
        </div>
    </main>

    <footer>
        &copy; 2025 Sistem Pengurusan Risiko Kuantum (QRMS). Semua hak terpelihara.
    </footer>

</body>
</html>

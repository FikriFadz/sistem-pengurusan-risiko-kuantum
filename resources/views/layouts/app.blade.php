<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pengurusan Risiko Kuantum')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100vh;
            background: #f5f7fa;
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: white;
            border-bottom: 1px solid #e8eef5;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .navbar h1 {
            font-size: 1.5rem;
            color: #2c3e50;
            font-weight: 700;
            margin: 0;
        }

        .navbar h1 span {
            color: #4361ee;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
            list-style: none;
        }

        .nav-links a,
        .nav-links button {
            color: #555;
            text-decoration: none;
            transition: color 0.3s ease;
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .nav-links a:hover,
        .nav-links button:hover {
            color: #4361ee;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 70px;
            width: 260px;
            height: calc(100vh - 70px);
            background: white;
            border-right: 1px solid #e8eef5;
            padding: 1.5rem 0;
            overflow-y: auto;
            z-index: 90;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu>li>a {
            display: block;
            padding: 0.75rem 1.5rem;
            color: #666;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            border-left: 3px solid transparent;
            font-size: 0.95rem;
        }

        .sidebar-menu>li>a:hover {
            color: #4361ee;
            background: #f0f5fa;
            border-left-color: #4361ee;
        }

        .sidebar-menu>li.active>a {
            color: #4361ee;
            background: #f0f5fa;
            border-left-color: #4361ee;
            font-weight: 600;
        }

        .submenu {
            list-style: none;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: #fafbfc;
        }

        .sidebar-menu>li.active .submenu {
            max-height: 800px;
        }

        .submenu li a {
            display: block;
            padding: 0.6rem 2.5rem;
            color: #888;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            border-left: 2px solid transparent;
        }

        .submenu li a:hover {
            color: #4361ee;
            border-left-color: #4361ee;
            background: #f1f4f9;
        }

        .main-content {
            margin-left: 260px;
            margin-top: 70px;
            padding: 2rem;
            min-height: calc(100vh - 70px);
        }

        .card {
            background: white;
            border: 1px solid #e8eef5;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border: 1px solid #e8eef5;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .stat-card .number {
            font-size: 2rem;
            font-weight: 700;
            color: #4361ee;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 0.7rem 1.5rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: #4361ee;
            color: white;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .badge {
            padding: 0.35rem 0.85rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success {
            background: #d5f4e6;
            color: #186a3b;
        }

        .badge-danger {
            background: #fadbd8;
            color: #922b21;
        }

        .badge-warning {
            background: #fdeae6;
            color: #a54021;
        }

        .badge-info {
            background: #d6eaf8;
            color: #1a4d7f;
        }

        .alert {
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: 6px;
        }

        .alert-success {
            background: #d5f4e6;
            color: #186a3b;
            border: 1px solid #27ae60;
        }

        .alert-danger {
            background: #fadbd8;
            color: #922b21;
            border: 1px solid #e74c3c;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                top: auto;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <h1>🔐 Sistem <span>QRMS</span></h1>
        <ul class="nav-links">
            @auth
                <li><strong>👤 {{ Auth::user()->nama }}</strong></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">🚪 Keluar</button>
                    </form>
                </li>
            @endauth
        </ul>
    </nav>

    <div class="sidebar">
        <ul class="sidebar-menu">
            @auth
                <li class="{{ request()->is('*/dashboard*') ? 'active' : '' }}">
                    <a
                        href="{{ Auth::user()->peranan === 'admin' ? route('admin.dashboard') : route('agensi.dashboard') }}">📊
                        Dashboard</a>
                </li>

                @if (Auth::user()->peranan === 'admin')
                    <li class="{{ request()->routeIs('admin.risiko.index', 'admin.risiko.show') ? 'active' : '' }}">
                        <a href="{{ route('admin.risiko.index') }}">📝 Senarai Risiko</a>
                    </li>

                    <li class="{{ request()->is('admin/pengguna*') ? 'active' : '' }}">
                        <a href="{{ route('admin.pengguna.index') }}">👥 Pengurusan Pengguna</a>
                    </li>

                    <li class="{{ request()->is('admin/data/jenis-aset*') ? 'active' : '' }}">
                        <a href="{{ route('admin.data.jenis-aset') }}">🏷️ Jenis Aset</a>
                    </li>

                    <li class="{{ request()->is('admin/data/kategori-risiko*') ? 'active' : '' }}">
                        <a href="{{ route('admin.data.kategori-risiko') }}">📋 Kategori Risiko</a>
                    </li>

                    <li class="{{ request()->is('admin/data/sub-kategori*') ? 'active' : '' }}">
                        <a href="{{ route('admin.data.sub-kategori-risiko') }}">📍 Sub-Kategori</a>
                    </li>

                    <li class="{{ request()->is('admin/data/kategori-punca-risiko*') ? 'active' : '' }}">
                        <a href="{{ route('admin.data.kategori-punca-risiko.index') }}">🎯 Kategori Punca</a>
                    </li>

                    <li class="{{ request()->is('admin/data/risiko*') ? 'active' : '' }}">
                        <a href="{{ route('admin.data.risiko') }}">⚠️ Risiko</a>
                    </li>

                    <li class="{{ request()->is('admin/data/punca-risiko*') ? 'active' : '' }}">
                        <a href="{{ route('admin.data.punca-risiko') }}">🔍 Punca Risiko</a>
                    </li>

                    <li class="{{ request()->is('admin/agensi*') ? 'active' : '' }}">
                        <a href="{{ route('admin.agensi.index') }}">🏢 Agensi</a>
                    </li>

                    <li class="{{ request()->routeIs('admin.risiko.laporan', 'agensi.risiko.laporan') ? 'active' : '' }}">
                        <a href="{{ route('admin.risiko.laporan') }}">📊 Laporan</a>
                    </li>
                @elseif(Auth::user()->peranan === 'agensi')
                    <li class="{{ request()->routeIs('agensi.risiko.index', 'agensi.risiko.show') ? 'active' : '' }}">
                        <a href="{{ route('agensi.risiko.index') }}">📝 Senarai Risiko</a>
                    </li>

                    <li class="{{ request()->routeIs('agensi.risiko.create') ? 'active' : '' }}">
                        <a href="{{ route('agensi.risiko.create') }}">➕ Daftar Risiko</a>
                    </li>

                    <li class="{{ request()->routeIs('agensi.aset.*') ? 'active' : '' }}">
                        <a href="#">🏢 Pengurusan Aset</a>
                        <ul class="submenu">
                            <li><a href="{{ route('agensi.aset.create') }}">➕ Tambah Aset</a></li>
                            <li><a href="{{ route('agensi.aset.index') }}">📋 Senarai Aset</a></li>
                        </ul>
                    </li>

                    <li class="{{ request()->routeIs('agensi.risiko.laporan') ? 'active' : '' }}">
                        <a href="{{ route('agensi.risiko.laporan') }}">📊 Laporan</a>
                    </li>
                @endif

                <hr style="margin: 1rem 1.5rem; border: 0; border-top: 1px solid #eee;">

                <li class="{{ request()->is('panduan*') ? 'active' : '' }}">
                    <a href="#">📖 Panduan Sistem</a>
                    <ul class="submenu">
                        <li><a href="#">📕 Manual Pengguna</a></li>
                        <li><a href="#">📙 Glosari Kuantum</a></li>
                    </ul>
                </li>
            @endauth
        </ul>
    </div>

    <div class="main-content">
        @if (session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">❌ {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('.sidebar-menu > li > a');

            sidebarLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    const parent = this.parentElement;
                    const submenu = parent.querySelector('.submenu');

                    if (submenu) {
                        e.preventDefault();
                        const isActive = parent.classList.contains('active');

                        // Close all others
                        document.querySelectorAll('.sidebar-menu > li').forEach(li => {
                            li.classList.remove('active');
                        });

                        if (!isActive) {
                            parent.classList.add('active');
                        }
                    }
                });
            });
        });
    </script>
</body>

</html>

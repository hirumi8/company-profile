<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | Uniteda Arkato</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-shell">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">UNITEDA ARKATO<span>ADMINISTRATOR</span></a>
            <nav aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.articles.index') }}">Berita</a>
                <a href="{{ route('admin.equipment.index') }}">Armada &amp; layanan</a>
                <a href="{{ route('admin.profile.edit') }}">Profil perusahaan</a>
                <a href="{{ route('admin.equipment.report') }}">Laporan PDF</a>
            </nav>
            <div class="admin-sidebar-bottom">
                <span>{{ request()->attributes->get('adminUser')->name }}</span>
                <form action="{{ route('admin.logout') }}" method="post">
                    @csrf
                    <button class="admin-sidebar-link" type="submit">Keluar</button>
                </form>
            </div>
        </aside>
        <main class="admin-main">
            <header class="admin-topbar">
                <a href="{{ route('projects.index') }}">Lihat website publik</a>
                <span>Panel Administrator</span>
            </header>
            <div class="admin-content">
                @if (session('status'))
                    <div class="admin-alert admin-alert-success" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="admin-alert admin-alert-error" role="alert">
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                @yield('content')
            </div>
            <footer class="admin-footer">Ivan Hilmi Hersony · NIM 251011701273</footer>
        </main>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Jelajahi portofolio proyek, katalog alat berat, profil, dan dokumentasi Uniteda Arkato dalam studi pembaruan website perusahaan.">
    <title>@yield('title', 'Portofolio Proyek')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <a href="#konten" class="visually-hidden-focusable p-3 bg-white">Lewati navigasi</a>
    @include('partials.header')

    <main id="konten" class="flex-grow-1">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>

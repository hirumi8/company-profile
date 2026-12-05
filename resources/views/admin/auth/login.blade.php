<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Uniteda Arkato</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-shell admin-login-shell">
    <main class="admin-login-card">
        <a class="admin-brand" href="{{ route('projects.index') }}">UNITEDA ARKATO<span>ADMINISTRATOR</span></a>
        <h1>Masuk ke panel.</h1>
        <p>Gunakan akun administrator untuk mengelola konten website.</p>
        @if ($errors->any())
            <div class="admin-alert admin-alert-error" role="alert">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('admin.login.store') }}" method="post" class="admin-form">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button type="submit" class="admin-button">Masuk</button>
        </form>
        <a class="admin-login-back" href="{{ route('projects.index') }}">Kembali ke website</a>
        <p class="admin-login-identity">Ivan Hilmi Hersony · NIM 251011701273</p>
    </main>
</body>
</html>

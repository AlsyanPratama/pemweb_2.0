<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - MoneyKos</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Kerangka halaman masuk dan daftar -->
    <div class="login">
        <div class="card login-card">
            <img src="{{ asset('img/brand/logo.svg') }}" alt="Logo" class="logo">
            <h1>Money<span>Kos</span></h1>
            <p class="muted">@yield('judul') ke akun keuangan kosmu</p>

            @if ($errors->any())
                <p class="err-text">{{ $errors->first() }}</p>
            @endif

            @yield('isi')
        </div>
    </div>
</body>
</html>

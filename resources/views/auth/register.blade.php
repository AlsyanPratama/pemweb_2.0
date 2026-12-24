<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - MoneyKos</title>
</head>
<body>
    <h1>Daftar MoneyKos</h1>

    @if ($errors->any())
        <p style="color: red">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <p><input type="text" name="name" value="{{ old('name') }}" placeholder="Nama" required></p>
        <p><input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required></p>
        <p><input type="password" name="password" placeholder="Password (min. 8)" required></p>
        <p><input type="password" name="password_confirmation" placeholder="Ulangi password" required></p>
        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</body>
</html>

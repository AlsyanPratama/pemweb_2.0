<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - MoneyKos</title>
</head>
<body>
    <h1>Masuk MoneyKos</h1>

    @if ($errors->any())
        <p style="color: red">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <p><input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required></p>
        <p><input type="password" name="password" placeholder="Password" required></p>
        <button type="submit">Masuk</button>
    </form>

    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</body>
</html>

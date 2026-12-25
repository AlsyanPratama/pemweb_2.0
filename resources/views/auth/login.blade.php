@extends('layouts.guest')

@section('judul', 'Masuk')

@section('isi')
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn primary">Masuk</button>
    </form>

    <p class="small muted">Belum punya akun? <a href="{{ route('register') }}" class="ok">Daftar</a></p>
@endsection

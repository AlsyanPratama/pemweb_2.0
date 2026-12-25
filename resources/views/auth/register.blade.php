@extends('layouts.guest')

@section('judul', 'Daftar')

@section('isi')
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama" required>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password (min. 8)" required>
        <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
        <button type="submit" class="btn primary">Daftar</button>
    </form>

    <p class="small muted">Sudah punya akun? <a href="{{ route('login') }}" class="ok">Masuk</a></p>
@endsection

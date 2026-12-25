<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - MoneyKos</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app">
        <!-- Sidebar -->
        <aside class="side">
            <div class="brand">
                <img src="{{ asset('img/brand/logo.svg') }}" alt="Logo" class="logo">
                <div><b>Money<span>Kos</span></b><small>Pengelola Keuangan Kos</small></div>
            </div>

            <nav>
                @foreach (['dashboard' => 'Dashboard', 'transaksi' => 'Transaksi', 'kategori' => 'Kategori', 'anggaran' => 'Anggaran Bulanan', 'laporan' => 'Laporan'] as $menu => $label)
                    <a href="{{ url($menu) }}" class="{{ request()->is($menu . '*') ? 'on' : '' }}">
                        <img src="{{ asset('img/icons/' . $menu . '.svg') }}" alt=""> {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="side-bottom">
                <div class="card user">
                    <div class="row"><span>Pengguna</span><b class="ok">{{ auth()->user()->name }}</b></div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn danger-soft">
                        <img src="{{ asset('img/icons/logout.svg') }}" alt=""> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <main>
            <!-- Header -->
            <div class="top">
                <div>
                    <h2>@yield('judul')</h2>
                    <p class="muted">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>

            <!-- Pesan sukses atau gagal -->
            <div id="toast">
                @if (session('sukses'))
                    <div class="toast">{{ session('sukses') }}</div>
                @endif
                @if ($errors->any())
                    <div class="toast err">{{ $errors->first() }}</div>
                @endif
            </div>

            <div id="view">
                @yield('isi')
            </div>
        </main>
    </div>
</body>
</html>

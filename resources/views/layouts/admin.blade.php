<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Kedai Bang Nadi</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<header class="topbar">
    <div class="brand">Kedai Bang Nadi</div>
    @auth
        <nav>
            <a href="{{ route('admin.pesanan') }}" class="{{ request()->routeIs('admin.pesanan*') ? 'aktif' : '' }}">Pantau Pesanan</a>
            <a href="{{ route('admin.menu') }}" class="{{ request()->routeIs('admin.menu*') ? 'aktif' : '' }}">Menu</a>
            <a href="{{ route('admin.riwayat') }}" class="{{ request()->routeIs('admin.riwayat') ? 'aktif' : '' }}">Riwayat</a>
            <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan') ? 'aktif' : '' }}">Laporan</a>
            <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                @csrf
                <button type="submit" class="link">Keluar</button>
            </form>
        </nav>
    @endauth
</header>

<main class="wrap">
    @if (session('sukses'))
        <div class="alert ok">{{ session('sukses') }}</div>
    @endif
    @if (session('gagal'))
        <div class="alert err">{{ session('gagal') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert err">
            <ul>
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
<script src="{{ asset('js/segar.js') }}" defer></script>
@stack('scripts')
</body>
</html>

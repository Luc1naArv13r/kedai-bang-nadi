<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Menu') - Kedai Bang Nadi</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
    @stack('head')
</head>
<body class="pelanggan">
<header class="topbar">
    <a href="{{ route('menu') }}" class="brand">Kedai Bang Nadi</a>
    <nav>
        <a href="{{ route('menu') }}" class="{{ request()->routeIs('menu*') ? 'aktif' : '' }}">Menu</a>
        <a href="{{ route('pesanan.saya') }}" class="{{ request()->routeIs('pesanan.saya') ? 'aktif' : '' }}">Pesanan Saya</a>
    </nav>
</header>

<main class="wrap">
    @if (session('meja'))
        <p class="muted">Meja {{ session('meja') }}</p>
    @endif
    @if (session('sukses'))
        <div class="alert ok">{{ session('sukses') }}</div>
    @endif
    @if (session('gagal'))
        <div class="alert err">{{ session('gagal') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert err">
            <ul>@foreach ($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')
</main>

@if (request()->routeIs('menu', 'menu.detail'))
    @php $ringkas = \App\Support\Keranjang::ringkas(); @endphp
    <div class="bar-bawah" id="bar-keranjang" @if ($ringkas['jumlah'] === 0) hidden @endif>
        <div>
            <strong><span id="bar-jumlah">{{ $ringkas['jumlah'] }}</span> item</strong><br>
            <span class="muted">Rp <span id="bar-total">{{ number_format($ringkas['total'], 0, ',', '.') }}</span></span>
        </div>
        <a href="{{ route('keranjang') }}" class="btn btn-hijau">Lihat Pesanan</a>
    </div>
@endif

<script>
// Tombol + / - pada menu: ubah jumlah tanpa memuat ulang halaman
document.addEventListener('click', async function (e) {
    const tombol = e.target.closest('[data-aksi]');
    if (!tombol) return;
    const wadah = tombol.closest('[data-menu]');
    if (!wadah) return;

    const url = tombol.dataset.aksi === 'kurang' ? wadah.dataset.urlMinus : wadah.dataset.urlPlus;
    const token = document.querySelector('meta[name="csrf-token"]').content;
    tombol.disabled = true;
    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        if (!res.ok) throw new Error('gagal');
        const d = await res.json();

        wadah.querySelector('.qty').textContent = d.jumlah;
        wadah.querySelector('.tombol-tambah').hidden = d.jumlah > 0;
        wadah.querySelector('.stepper').hidden = d.jumlah === 0;

        const bar = document.getElementById('bar-keranjang');
        if (bar) {
            document.getElementById('bar-jumlah').textContent = d.jumlah_total;
            document.getElementById('bar-total').textContent = d.total_format;
            bar.hidden = d.jumlah_total === 0;
        }
    } catch (err) {
        window.location.reload();
    } finally {
        tombol.disabled = false;
    }
});
</script>
<script src="{{ asset('js/segar.js') }}" defer></script>
@stack('scripts')
</body>
</html>

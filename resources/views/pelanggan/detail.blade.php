@extends('layouts.pelanggan')
@section('title', $menu->nama_menu)

@section('content')
<a href="{{ route('menu') }}" class="muted">&larr; Kembali ke menu</a>

<div class="foto-besar">
    @if ($menu->foto)
        <img src="{{ asset($menu->foto) }}" alt="{{ $menu->nama_menu }}">
    @else
        <div class="foto-kosong">Foto</div>
    @endif
</div>

<h1>{{ $menu->nama_menu }}</h1>
<div class="harga besar">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
<p class="muted">{{ $menu->kategori }}</p>
@if ($menu->deskripsi)
    <p>{{ $menu->deskripsi }}</p>
@endif

<form method="POST" action="{{ route('keranjang.tambah') }}" class="form-kartu">
    @csrf
    <input type="hidden" name="id_menu" value="{{ $menu->id_menu }}">

    <label for="jumlah">Jumlah</label>
    <input type="number" id="jumlah" name="jumlah" min="1" max="99" value="{{ old('jumlah', 1) }}" required>

    <label for="catatan">Catatan (opsional)</label>
    <input type="text" id="catatan" name="catatan" maxlength="100" value="{{ old('catatan') }}" placeholder="Contoh: sambal dipisah">

    <button type="submit" class="btn btn-hijau btn-penuh">Tambah ke Pesanan</button>
</form>
<div class="ruang-bawah"></div>
@endsection

@extends('layouts.pelanggan')
@section('title', 'Menu')

@section('content')
<div class="chip-baris lengket">
    @foreach ($kategori as $k)
        <a class="chip" href="#kat-{{ \Illuminate\Support\Str::slug($k) }}">{{ $k }}</a>
    @endforeach
</div>

@foreach ($kategori as $k)
    <h2 class="seksi" id="kat-{{ \Illuminate\Support\Str::slug($k) }}">{{ $k }}</h2>
    @forelse ($menu->get($k, collect()) as $m)
        @php $qty = $keranjang[$m->id_menu]['jumlah'] ?? 0; @endphp
        <div class="menu-item">
            <div class="menu-info">
                <a href="{{ route('menu.detail', $m->id_menu) }}" class="nama-menu">{{ $m->nama_menu }}</a>
                <div class="harga">{{ number_format($m->harga, 0, ',', '.') }}</div>
                <a href="{{ route('menu.detail', $m->id_menu) }}" class="btn btn-kecil btn-abu">Detail</a>
            </div>
            <div class="foto-wrap">
                <div class="foto">
                    @if ($m->foto)
                        <img src="{{ asset($m->foto) }}" alt="{{ $m->nama_menu }}">
                    @else
                        <div class="foto-kosong">Foto</div>
                    @endif
                </div>
                <div class="tambah-overlay" data-menu="{{ $m->id_menu }}"
                     data-url-plus="{{ route('keranjang.plus', $m->id_menu) }}"
                     data-url-minus="{{ route('keranjang.minus', $m->id_menu) }}">
                    <button type="button" class="btn btn-kecil btn-hijau tombol-tambah" data-aksi="tambah" @if ($qty > 0) hidden @endif>+ Tambah</button>
                    <div class="stepper" @if ($qty === 0) hidden @endif>
                        <button type="button" class="stepper-btn" data-aksi="kurang" aria-label="Kurangi">&minus;</button>
                        <span class="qty">{{ $qty }}</span>
                        <button type="button" class="stepper-btn" data-aksi="tambah" aria-label="Tambah">+</button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="muted">Belum ada menu.</p>
    @endforelse
@endforeach
<div class="ruang-bawah"></div>
@endsection

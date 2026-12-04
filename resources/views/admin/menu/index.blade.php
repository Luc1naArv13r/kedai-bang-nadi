@extends('layouts.admin')
@section('title', 'Kelola Menu')

@section('content')
<div class="judul-baris">
    <h1>Kelola Menu</h1>
    <a href="{{ route('admin.menu.tambah') }}" class="btn btn-hijau">+ Tambah Menu</a>
</div>

@foreach ($kategori as $kat)
    <h2 class="seksi">{{ $kat }}</h2>
    @forelse ($menu->get($kat, collect()) as $m)
        <div class="kartu menu-baris">
            <div class="menu-info">
                <strong>{{ $m->nama_menu }}</strong>
                <div class="muted">{{ $m->id_menu }}</div>
                <div>{{ number_format($m->harga, 0, ',', '.') }}</div>
                <div class="aksi">
                    <a href="{{ route('admin.menu.ubah', $m->id_menu) }}" class="btn btn-abu">Ubah</a>
                    <form method="POST" action="{{ route('admin.menu.hapus', $m->id_menu) }}" onsubmit="return confirm('Hapus menu {{ $m->nama_menu }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-merah">Hapus</button>
                    </form>
                </div>
            </div>
            <div class="foto">
                @if ($m->foto)
                    <img src="{{ asset($m->foto) }}" alt="{{ $m->nama_menu }}">
                @else
                    <div class="foto-kosong">Foto</div>
                @endif
            </div>
        </div>
    @empty
        <p class="muted">Belum ada menu.</p>
    @endforelse
@endforeach
@endsection

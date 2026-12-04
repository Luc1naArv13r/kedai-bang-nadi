@extends('layouts.pelanggan')
@section('title', 'Pesanan Saya')

@section('content')
<h1>Pesanan Saya</h1>
<p class="muted">Hanya pesanan yang dibuat dari perangkat ini yang ditampilkan.</p>

<div id="daftar-saya" data-segar="15">
@forelse ($pesanan as $p)
    <a href="{{ route('pesanan.status', $p->id_pesanan) }}" class="kartu kartu-link">
        <div class="kartu-judul">{{ $p->id_pesanan }} | {{ $p->waktu_pesan->format('d/m/Y H:i') }}</div>
        <div class="muted">Status: {{ str_replace('_', ' ', $p->status_pesanan) }}</div>
        <div class="total">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</div>
    </a>
@empty
    <p class="muted">Belum ada pesanan.</p>
    <a href="{{ route('menu') }}" class="btn btn-hijau">Lihat Menu</a>
@endforelse
</div>
@endsection

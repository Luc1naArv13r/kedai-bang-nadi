@extends('layouts.pelanggan')
@section('title', 'Pesanan ' . $pesanan->id_pesanan)

@section('content')
@php
    $langkah = ['Menunggu Pembayaran', 'Dibayar', 'Diproses', 'Selesai'];
    $posisi  = ['menunggu_pembayaran' => 0, 'dibayar' => 1, 'diproses' => 2, 'selesai' => 3][$pesanan->status_pesanan] ?? -1;
    $metode  = $bayar?->metode?->nama_metode ?? '-';
@endphp

<div id="isi-status" data-segar="8" @if (in_array($pesanan->status_pesanan, ['selesai', 'dibatalkan'], true)) data-berhenti="1" @endif>

<div class="nomor-pesanan">
    <span class="muted">Nomor Pesanan</span>
    <strong>{{ $pesanan->id_pesanan }}</strong>
    <span class="muted">{{ $pesanan->nama_pemesan }} | Meja {{ $pesanan->nomor_meja ?? '-' }}</span>
</div>

@if ($pesanan->status_pesanan === 'dibatalkan')
    <div class="alert err">Pesanan ini dibatalkan.</div>
@else
    <ol class="langkah">
        @foreach ($langkah as $n => $label)
            <li class="{{ $n <= $posisi ? 'sudah' : '' }}"><span class="titik"></span>{{ $label }}</li>
        @endforeach
    </ol>
@endif

@if ($pesanan->status_pesanan === 'selesai')
    <div class="notif-siap">Pesanan Anda sudah siap!</div>
@elseif ($pesanan->status_pesanan === 'diproses')
    <div class="notif-proses">Pesanan Anda sedang diproses.</div>
@elseif ($pesanan->status_pesanan === 'dibayar')
    <div class="notif-proses">Pembayaran diterima. Menunggu pesanan dikonfirmasi pemilik.</div>
@endif

@if ($pesanan->status_pesanan === 'menunggu_pembayaran')
    <div class="kartu">
        <div class="kartu-judul">Pembayaran | {{ $metode }}</div>
        <div class="total">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</div>

        @if ($bayar?->id_metode === 'MO1')
            <div class="qris-kotak">QRIS<br><small>akan tampil setelah payment gateway tersambung</small></div>
            <p class="muted">Scan QRIS dengan aplikasi bank atau e-wallet. Halaman ini diperbarui otomatis.</p>
            @if (app()->environment('local'))
                <form method="POST" action="{{ route('pesanan.simulasi', $pesanan->id_pesanan) }}">
                    @csrf
                    <button type="submit" class="btn btn-abu">[Pengembangan] Tandai sudah dibayar</button>
                </form>
            @endif
        @elseif ($bayar?->id_metode === 'MO2')
            <p>Silakan bayar <strong>tunai di kasir</strong> dengan menyebutkan nomor pesanan <strong>{{ $pesanan->id_pesanan }}</strong>. Pembayaran akan dikonfirmasi oleh pemilik.</p>
        @else
            <p>Silakan <strong>transfer</strong> sesuai total pesanan
                @if (config('kedai.rekening')) ke <strong>{{ config('kedai.rekening') }}</strong>@endif,
                lalu sebutkan nomor pesanan <strong>{{ $pesanan->id_pesanan }}</strong> ke pemilik untuk dikonfirmasi.</p>
        @endif

        <form method="POST" action="{{ route('pesanan.batalkan', $pesanan->id_pesanan) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
            @csrf
            <button type="submit" class="btn btn-merah">Batalkan Pesanan</button>
        </form>
    </div>
@endif

<h2 class="seksi">Rincian Pesanan</h2>
<div class="kartu">
    @foreach ($pesanan->detail as $d)
        <div class="baris">
            <div>
                <strong>{{ $d->menu?->nama_menu ?? $d->id_menu }}</strong> <span class="muted">x{{ $d->jumlah }}</span><br>
                <small class="muted">Catatan: {{ $d->catatan ?: '-' }}</small>
            </div>
            <div>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</div>
        </div>
    @endforeach
    <div class="total">Total Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }} <span class="muted">({{ $pesanan->jumlah_item }} item)</span></div>
</div>
<a href="{{ route('menu') }}" class="btn btn-abu">Kembali ke Menu</a>
</div>
<div class="ruang-bawah"></div>
@endsection

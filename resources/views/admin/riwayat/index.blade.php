@extends('layouts.admin')
@section('title', 'Riwayat Pesanan')

@section('content')
<h1>Riwayat Pesanan</h1>

<div class="chip-baris">
    @foreach (['hari' => 'Hari ini', 'minggu' => '7 hari', 'bulan' => 'Bulan ini'] as $kode => $label)
        <a href="{{ route('admin.riwayat', ['rentang' => $kode]) }}" class="chip {{ $rentang === $kode ? 'aktif' : '' }}">{{ $label }}</a>
    @endforeach
</div>

<div id="daftar-riwayat" data-segar="30">
@forelse ($pesanan as $p)
    <div class="kartu">
        <div class="kartu-judul">Order #{{ $p->id_pesanan }} | {{ $p->waktu_pesan->format('d/m/Y H:i') }} | Meja {{ $p->nomor_meja ?? '-' }}</div>
        <div class="muted">Pemesan: {{ $p->nama_pemesan }}</div>
        @foreach ($p->detail as $d)
            <div class="baris">
                <div>{{ $d->menu?->nama_menu ?? $d->id_menu }} <span class="muted">x{{ $d->jumlah }}</span></div>
                <div>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</div>
            </div>
        @endforeach
        <div class="total">Total Rp {{ number_format($p->total_harga, 0, ',', '.') }} <span class="muted">| {{ $p->pembayaran->last()?->metode?->nama_metode ?? '-' }}</span></div>
    </div>
@empty
    <p class="muted">Belum ada pesanan yang selesai pada rentang ini.</p>
@endforelse
</div>
@endsection

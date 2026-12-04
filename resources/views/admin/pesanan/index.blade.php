@extends('layouts.admin')
@section('title', 'Pantau Pesanan')

@section('content')
<h1>Pantau Pesanan</h1>

<div id="daftar-pesanan" data-segar="10" data-bunyi="1">

@php
    $seksi = [
        ['Menunggu Pembayaran', $menunggu],
        ['Pesanan Baru (Sudah Dibayar)', $baru],
        ['Pesanan Diproses', $diproses],
    ];
@endphp

@foreach ($seksi as [$judul, $daftar])
    <h2 class="seksi">{{ $judul }}</h2>

    @forelse ($daftar as $p)
        @php
            $bayar = $p->pembayaran->sortByDesc('created_at')->first();
            $metode = $bayar?->metode?->nama_metode ?? '-';
            $isManual = $bayar && in_array($bayar->id_metode, $metodeManual, true);
        @endphp
        <div class="kartu">
            <div class="kartu-judul">Order #{{ $p->id_pesanan }} | {{ $p->waktu_pesan->format('H:i') }} | Meja {{ $p->nomor_meja ?? '-' }}</div>
            <div class="muted">Pemesan: {{ $p->nama_pemesan }}</div>

            @foreach ($p->detail as $d)
                <div class="baris">
                    <div>
                        <strong>{{ $d->menu?->nama_menu ?? $d->id_menu }}</strong>
                        <span class="muted">x{{ $d->jumlah }}</span><br>
                        <small class="muted">Catatan: {{ $d->catatan ?: '-' }}</small>
                    </div>
                    <div>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</div>
                </div>
            @endforeach

            <div class="muted">Jenis Pembayaran | {{ $metode }}</div>
            <div class="total">Total Rp {{ number_format($p->total_harga, 0, ',', '.') }} <span class="muted">({{ $p->jumlah_item }} item)</span></div>

            <div class="aksi">
                @if ($p->status_pesanan === 'menunggu_pembayaran')
                    @if ($isManual)
                        <form method="POST" action="{{ route('admin.pesanan.bayar', $p->id_pesanan) }}">@csrf
                            <button class="btn btn-hijau">Konfirmasi Pembayaran</button>
                        </form>
                    @else
                        <span class="muted">Menunggu pembayaran QRIS (dicek otomatis)</span>
                    @endif
                @elseif ($p->status_pesanan === 'dibayar')
                    <form method="POST" action="{{ route('admin.pesanan.proses', $p->id_pesanan) }}">@csrf
                        <button class="btn btn-hijau">Konfirmasi Pesanan</button>
                    </form>
                @elseif ($p->status_pesanan === 'diproses')
                    <form method="POST" action="{{ route('admin.pesanan.selesai', $p->id_pesanan) }}">@csrf
                        <button class="btn btn-hijau">Selesaikan Pesanan</button>
                    </form>
                @endif

                @if (in_array($p->status_pesanan, ['menunggu_pembayaran', 'dibayar'], true))
                    <form method="POST" action="{{ route('admin.pesanan.batal', $p->id_pesanan) }}" onsubmit="return confirm('Hapus pesanan ini?')">@csrf
                        <button class="btn btn-merah">Hapus Pesanan</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p class="muted">Tidak ada pesanan.</p>
    @endforelse
@endforeach
</div>
@endsection

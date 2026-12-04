@php
    $metode = $bayar?->metode?->nama_metode ?? '-';
    $statusBayar = match ($bayar?->status_pembayaran) {
        'berhasil'    => 'Lunas',
        'menunggu'    => 'Belum dibayar',
        'gagal'       => 'Dibatalkan',
        'kedaluwarsa' => 'Kedaluwarsa',
        default       => '-',
    };
@endphp
<div class="struk">
    <div class="struk-judul">KEDAI BANG NADI</div>
    <div class="struk-sub">Struk Pesanan</div>
    <div class="struk-garis"></div>
    <div class="struk-baris"><span>No. Pesanan</span><span>{{ $pesanan->id_pesanan }}</span></div>
    <div class="struk-baris"><span>Tanggal</span><span>{{ $pesanan->waktu_pesan->format('d/m/Y H:i') }}</span></div>
    <div class="struk-baris"><span>Meja</span><span>{{ $pesanan->nomor_meja ?? '-' }}</span></div>
    <div class="struk-baris"><span>Nama</span><span>{{ $pesanan->nama_pemesan }}</span></div>
    <div class="struk-garis"></div>

    @foreach ($pesanan->detail as $d)
        @php $satuan = intdiv($d->subtotal, max(1, $d->jumlah)); /* harga satuan saat dipesan */ @endphp
        <div class="struk-item">
            <div>{{ $d->menu?->nama_menu ?? $d->id_menu }}</div>
            <div class="struk-baris">
                <span>&nbsp;&nbsp;{{ $d->jumlah }} x {{ number_format($satuan, 0, ',', '.') }}</span>
                <span>{{ number_format($d->subtotal, 0, ',', '.') }}</span>
            </div>
            @if ($d->catatan)
                <div class="struk-catatan">&nbsp;&nbsp;Catatan: {{ $d->catatan }}</div>
            @endif
        </div>
    @endforeach

    <div class="struk-garis"></div>
    <div class="struk-baris"><span>Jumlah item</span><span>{{ $pesanan->jumlah_item }}</span></div>
    <div class="struk-baris struk-total"><span>TOTAL</span><span>{{ number_format($pesanan->total_harga, 0, ',', '.') }}</span></div>
    <div class="struk-garis"></div>
    <div class="struk-baris"><span>Pembayaran</span><span>{{ $metode }}</span></div>
    <div class="struk-baris"><span>Status</span><span>{{ $statusBayar }}</span></div>
    @if ($bayar?->waktu_bayar)
        <div class="struk-baris"><span>Dibayar</span><span>{{ $bayar->waktu_bayar->format('d/m/Y H:i') }}</span></div>
    @endif
    <div class="struk-garis"></div>
    <div class="struk-terima">Terima kasih, selamat menikmati!</div>
</div>

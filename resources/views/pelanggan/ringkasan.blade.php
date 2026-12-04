@extends('layouts.pelanggan')
@section('title', 'Konfirmasi Pesanan')

@section('content')
<h1>Konfirmasi Pesanan</h1>

@if (empty($item))
    <p class="muted">Pesanan masih kosong.</p>
    <a href="{{ route('menu') }}" class="btn btn-hijau">Lihat Menu</a>
@else
    <h2 class="seksi">Daftar Pesanan</h2>
    @foreach ($item as $i)
        <div class="kartu">
            <div class="baris">
                <div>
                    <strong>{{ $i['menu']->nama_menu }}</strong><br>
                    <small class="muted">Catatan: {{ $i['catatan'] ?: '-' }}</small>
                </div>
                <div>Rp {{ number_format($i['subtotal'], 0, ',', '.') }}</div>
            </div>
            <div class="aksi aksi-jumlah">
                <div class="stepper stepper-tetap">
                    <form method="POST" action="{{ route('keranjang.minus', $i['menu']->id_menu) }}">@csrf
                        <button type="submit" class="stepper-btn" aria-label="Kurangi">&minus;</button>
                    </form>
                    <span class="qty">{{ $i['jumlah'] }}</span>
                    <form method="POST" action="{{ route('keranjang.plus', $i['menu']->id_menu) }}">@csrf
                        <button type="submit" class="stepper-btn" aria-label="Tambah">+</button>
                    </form>
                </div>
                <form method="POST" action="{{ route('keranjang.hapus', $i['menu']->id_menu) }}">@csrf
                    <button type="submit" class="btn btn-merah btn-kecil">Hapus</button>
                </form>
            </div>
        </div>
    @endforeach

    <div class="total">Total Rp {{ number_format($total, 0, ',', '.') }} <span class="muted">({{ $jumlahItem }} item)</span></div>

    <form method="POST" action="{{ route('pesanan.simpan') }}" class="form-kartu">
        @csrf
        <label for="nama_pemesan">Nama (opsional, kosongkan untuk "Pelanggan ke-n")</label>
        <input type="text" id="nama_pemesan" name="nama_pemesan" maxlength="50" value="{{ old('nama_pemesan') }}">

        @if (session('meja'))
            <div class="meja-info">Meja <strong>{{ session('meja') }}</strong> <span class="muted">(terdeteksi otomatis dari QR)</span></div>
        @else
            <div class="alert err">Nomor meja belum terdeteksi. Scan QR di meja Anda, atau isi nomor meja di bawah.</div>
            <label for="nomor_meja">Nomor Meja</label>
            <input type="text" id="nomor_meja" name="nomor_meja" maxlength="5" value="{{ old('nomor_meja') }}" placeholder="Contoh: 5" required>
        @endif

        <label>Metode Pembayaran</label>
        <div class="pilihan">
            @foreach ($metode as $m)
                <label class="pilih-metode">
                    <input type="radio" name="id_metode" value="{{ $m->id_metode }}" @checked(old('id_metode', 'MO1') === $m->id_metode) required>
                    {{ $m->nama_metode }}
                </label>
            @endforeach
        </div>

        <button type="submit" class="btn btn-hijau btn-penuh">Kirim Pesanan</button>
    </form>
    <a href="{{ route('menu') }}" class="muted">&larr; Tambah menu lagi</a>
@endif
<div class="ruang-bawah"></div>
@endsection

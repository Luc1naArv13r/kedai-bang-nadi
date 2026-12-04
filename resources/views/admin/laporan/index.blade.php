@extends('layouts.admin')
@section('title', 'Laporan Pemesanan')

@section('content')
<h1>Laporan Pemesanan</h1>

<form method="GET" action="{{ route('admin.laporan') }}" class="filter" id="form-laporan">
    <div>
        <label for="periode">Periode</label>
        <select id="periode" name="periode">
            <option value="mingguan" @selected($periode === 'mingguan')>Mingguan</option>
            <option value="bulanan" @selected($periode === 'bulanan')>Bulanan (1 bulan penuh)</option>
            <option value="rentang" @selected($periode === 'rentang')>Rentang tanggal</option>
        </select>
    </div>

    <div class="grup-periode" data-periode="mingguan">
        <label for="tanggal">Tanggal dalam minggu</label>
        <input type="date" id="tanggal" name="tanggal" value="{{ $acuan->format('Y-m-d') }}">
    </div>

    <div class="grup-periode" data-periode="bulanan">
        <label for="bulan">Bulan</label>
        <input type="month" id="bulan" name="bulan" value="{{ $bulan->format('Y-m') }}">
    </div>

    <div class="grup-periode" data-periode="rentang">
        <label for="dari">Dari tanggal</label>
        <input type="date" id="dari" name="dari" value="{{ $dari->format('Y-m-d') }}">
    </div>
    <div class="grup-periode" data-periode="rentang">
        <label for="sampai">Sampai tanggal</label>
        <input type="date" id="sampai" name="sampai" value="{{ $sampai->format('Y-m-d') }}">
    </div>

    <button type="submit" class="btn btn-hijau">Tampilkan</button>
</form>

<p class="muted">
    Periode: <strong>{{ $mulai->format('d/m/Y') }}</strong> s.d. <strong>{{ $akhir->format('d/m/Y') }}</strong>
    @if ($periode === 'bulanan') (satu bulan penuh) @elseif ($periode === 'mingguan') (Senin - Minggu) @endif
    &middot; pesanan yang sudah dibayar
</p>

<div class="ringkas">
    <div class="ringkas-kotak"><span class="muted">Jumlah Pesanan</span><strong>{{ $jumlah }}</strong></div>
    <div class="ringkas-kotak"><span class="muted">Jumlah Item</span><strong>{{ $jumlahItem }}</strong></div>
    <div class="ringkas-kotak"><span class="muted">Total Nilai Pesanan</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
</div>

<h2 class="seksi">Rincian per Hari</h2>
<table class="tabel">
    <thead><tr><th>Tanggal</th><th>Jumlah Pesanan</th><th>Total (Rp)</th></tr></thead>
    <tbody>
    @forelse ($rincian as $tanggalRincian => $r)
        <tr>
            <td>{{ \Carbon\Carbon::parse($tanggalRincian)->format('d/m/Y') }}</td>
            <td>{{ $r['jumlah'] }}</td>
            <td>{{ number_format($r['total'], 0, ',', '.') }}</td>
        </tr>
    @empty
        <tr><td colspan="3" class="muted">Belum ada pesanan pada periode ini.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection

@push('scripts')
<script>
(function () {
    const pilih = document.getElementById('periode');
    function atur() {
        document.querySelectorAll('.grup-periode').forEach(function (el) {
            el.hidden = el.dataset.periode !== pilih.value;
        });
    }
    pilih.addEventListener('change', atur);
    atur();
})();
</script>
@endpush

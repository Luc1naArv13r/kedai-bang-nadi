<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Pesanan yang dihitung: sudah dibayar (dibayar, diproses, selesai)
    private const STATUS_HITUNG = ['dibayar', 'diproses', 'selesai'];
    private const MAKS_HARI_RENTANG = 366;

    private function tanggal(?string $nilai, Carbon $default): Carbon
    {
        try {
            return $nilai ? Carbon::parse($nilai) : $default->copy();
        } catch (\Throwable $e) {
            return $default->copy();
        }
    }

    private function bulan(?string $nilai, Carbon $default): Carbon
    {
        try {
            // tanda "!" mereset hari ke tanggal 1, supaya tidak meluap (mis. 31 Februari)
            return $nilai ? Carbon::createFromFormat('!Y-m', $nilai) : $default->copy()->startOfMonth();
        } catch (\Throwable $e) {
            return $default->copy()->startOfMonth();
        }
    }

    public function index(Request $request)
    {
        $periode = in_array($request->query('periode'), ['mingguan', 'bulanan', 'rentang'], true)
            ? $request->query('periode') : 'mingguan';

        $sekarang = Carbon::now();
        $acuan  = $this->tanggal($request->query('tanggal'), $sekarang);              // untuk mingguan
        $bulan  = $this->bulan($request->query('bulan'), $sekarang);                   // untuk bulanan
        $dari   = $this->tanggal($request->query('dari'), $sekarang->copy()->startOfMonth());   // untuk rentang
        $sampai = $this->tanggal($request->query('sampai'), $sekarang);

        if ($periode === 'bulanan') {
            // satu bulan penuh: dari tanggal 1 sampai tanggal terakhir bulan tersebut
            $mulai = $bulan->copy()->startOfMonth();
            $akhir = $bulan->copy()->endOfMonth();
        } elseif ($periode === 'rentang') {
            if ($dari->gt($sampai)) {
                [$dari, $sampai] = [$sampai, $dari];
            }
            if ($dari->diffInDays($sampai) > self::MAKS_HARI_RENTANG) {
                $dari = $sampai->copy()->subDays(self::MAKS_HARI_RENTANG);
            }
            $mulai = $dari->copy()->startOfDay();
            $akhir = $sampai->copy()->endOfDay();
        } else {
            $mulai = $acuan->copy()->startOfWeek();   // Senin
            $akhir = $acuan->copy()->endOfWeek();     // Minggu
        }

        $pesanan = Pesanan::whereIn('status_pesanan', self::STATUS_HITUNG)
            ->whereBetween('waktu_pesan', [$mulai, $akhir])
            ->orderBy('waktu_pesan')
            ->get();

        $rincian = $pesanan->groupBy(fn ($p) => $p->waktu_pesan->format('Y-m-d'))->map(fn ($g) => [
            'jumlah' => $g->count(),
            'total'  => $g->sum('total_harga'),
        ]);

        return view('admin.laporan.index', [
            'periode'    => $periode,
            'acuan'      => $acuan,
            'bulan'      => $bulan,
            'dari'       => $dari,
            'sampai'     => $sampai,
            'mulai'      => $mulai,
            'akhir'      => $akhir,
            'jumlah'     => $pesanan->count(),
            'total'      => $pesanan->sum('total_harga'),
            'jumlahItem' => $pesanan->sum('jumlah_item'),
            'rincian'    => $rincian,
        ]);
    }
}

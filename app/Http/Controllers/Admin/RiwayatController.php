<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $rentang = in_array($request->query('rentang'), ['hari', 'minggu', 'bulan'], true) ? $request->query('rentang') : 'hari';

        $mulai = match ($rentang) {
            'minggu' => Carbon::now()->subDays(6)->startOfDay(),
            'bulan'  => Carbon::now()->startOfMonth(),
            default  => Carbon::now()->startOfDay(),
        };

        $pesanan = Pesanan::with(['detail.menu', 'pembayaran.metode'])
            ->where('status_pesanan', 'selesai')
            ->where('waktu_pesan', '>=', $mulai)
            ->orderByDesc('waktu_pesan')
            ->get();

        return view('admin.riwayat.index', compact('pesanan', 'rentang'));
    }
}

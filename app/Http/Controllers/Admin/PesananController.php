<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;

class PesananController extends Controller
{
    // Metode yang dikonfirmasi manual oleh pemilik (QRIS dicek otomatis lewat payment gateway)
    private const METODE_MANUAL = ['MO2', 'MO3']; // Tunai, Transfer

    public function index()
    {
        $ambil = fn (string $status) => Pesanan::with(['detail.menu', 'pembayaran.metode'])
            ->where('status_pesanan', $status)
            ->orderBy('waktu_pesan')
            ->get();

        return view('admin.pesanan.index', [
            'menunggu' => $ambil('menunggu_pembayaran'),
            'baru'     => $ambil('dibayar'),
            'diproses' => $ambil('diproses'),
            'metodeManual' => self::METODE_MANUAL,
        ]);
    }

    // Tunai / Transfer: pemilik mengonfirmasi pembayaran -> status pesanan menjadi dibayar
    public function konfirmasiPembayaran(Pesanan $pesanan)
    {
        $bayar = $pesanan->pembayaran()->where('status_pembayaran', 'menunggu')->latest('created_at')->first();

        if ($pesanan->status_pesanan !== 'menunggu_pembayaran' || !$bayar || !in_array($bayar->id_metode, self::METODE_MANUAL, true)) {
            return back()->with('gagal', 'Pembayaran ini tidak bisa dikonfirmasi manual.');
        }

        $bayar->update(['status_pembayaran' => 'berhasil', 'waktu_bayar' => now()]);
        $pesanan->update(['status_pesanan' => 'dibayar']);

        return back()->with('sukses', "Pembayaran pesanan {$pesanan->id_pesanan} dikonfirmasi.");
    }

    // Konfirmasi Pesanan: dibayar -> diproses
    public function proses(Pesanan $pesanan)
    {
        if ($pesanan->status_pesanan !== 'dibayar') {
            return back()->with('gagal', 'Hanya pesanan yang sudah dibayar yang bisa dikonfirmasi.');
        }
        $pesanan->update(['status_pesanan' => 'diproses']);
        return back()->with('sukses', "Pesanan {$pesanan->id_pesanan} sedang diproses.");
    }

    // Selesaikan Pesanan: diproses -> selesai (pelanggan menerima notifikasi pesanan siap)
    public function selesai(Pesanan $pesanan)
    {
        if ($pesanan->status_pesanan !== 'diproses') {
            return back()->with('gagal', 'Hanya pesanan yang sedang diproses yang bisa diselesaikan.');
        }
        $pesanan->update(['status_pesanan' => 'selesai']);
        return back()->with('sukses', "Pesanan {$pesanan->id_pesanan} selesai.");
    }

    // Hapus Pesanan: hanya sebelum diproses
    public function batal(Pesanan $pesanan)
    {
        if (!in_array($pesanan->status_pesanan, ['menunggu_pembayaran', 'dibayar'], true)) {
            return back()->with('gagal', 'Pesanan yang sudah diproses tidak bisa dibatalkan.');
        }
        $pesanan->update(['status_pesanan' => 'dibatalkan']);
        return back()->with('sukses', "Pesanan {$pesanan->id_pesanan} dibatalkan.");
    }
}

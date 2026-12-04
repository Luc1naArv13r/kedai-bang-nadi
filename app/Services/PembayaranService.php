<?php

namespace App\Services;

use App\Models\Pembayaran;

/**
 * Tempat integrasi payment gateway (QRIS).
 * Gateway belum dipilih, jadi kedua fungsi ini masih kerangka.
 * Setelah gateway dipilih, isi sesuai dokumentasi gateway tersebut.
 */
class PembayaranService
{
    // Meminta gateway membuat QRIS untuk pembayaran ini. Kembalikan data/URL QRIS, atau null.
    public function buatQris(Pembayaran $pembayaran): ?string
    {
        // TODO: panggil API gateway (buat transaksi QRIS dengan nominal $pembayaran->jumlah_bayar),
        //       simpan ID transaksi gateway ke $pembayaran->order_id_gateway, lalu kembalikan QRIS-nya.
        return null;
    }

    // Memeriksa status pembayaran ke gateway (dipanggil saat pelanggan membuka halaman status).
    public function perbaruiStatus(Pembayaran $pembayaran): void
    {
        // TODO: tanyakan status ke gateway memakai $pembayaran->order_id_gateway.
        // Jika berhasil:
        //   $pembayaran->update(['status_pembayaran' => 'berhasil', 'waktu_bayar' => now()]);
        //   $pembayaran->pesanan->update(['status_pesanan' => 'dibayar']);
        // Jika gagal / kedaluwarsa:
        //   $pembayaran->update(['status_pembayaran' => 'gagal']);   // atau 'kedaluwarsa'
    }
}

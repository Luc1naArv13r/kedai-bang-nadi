<?php

namespace Database\Seeders;

use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Database\Seeder;

// Data contoh untuk mencoba halaman admin (jalankan setelah DatabaseSeeder)
class PesananContohSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // id, nama, meja, status, waktu, [[id_menu, jumlah, catatan, harga]], metode, statusBayar
            ['P0001', 'Budi', '2', 'dibayar',             now()->subMinutes(15), [['M101', 2, 'Sambal dipisah', 20000], ['M201', 1, null, 10000]], 'MO1', 'berhasil'],
            ['P0002', 'Sari', '5', 'menunggu_pembayaran', now()->subMinutes(8),  [['M101', 1, null, 20000], ['MP01', 1, null, 5000]],            'MO2', 'menunggu'],
            ['P0003', 'Andi', '1', 'diproses',            now()->subMinutes(25), [['M201', 2, 'Es batu sedikit', 10000]],                          'MO3', 'berhasil'],
            ['P0004', 'Rina', '2', 'selesai',             now()->subDay()->setTime(12, 40), [['M101', 1, null, 20000], ['M201', 1, null, 10000]], 'MO1', 'berhasil'],
            ['P0005', 'Dewi', '4', 'selesai',             now()->subDays(4)->setTime(13, 5), [['M101', 3, null, 20000]],                           'MO2', 'berhasil'],
        ];

        Pesanan::whereIn('id_pesanan', array_column($data, 0))->delete(); // detail & pembayaran ikut terhapus (cascade)

        $nomorBayar = 1;
        foreach ($data as [$id, $nama, $meja, $status, $waktu, $items, $metode, $statusBayar]) {
            $jumlahItem = array_sum(array_column($items, 1));
            $total = array_sum(array_map(fn ($i) => $i[1] * $i[3], $items));

            Pesanan::create([
                'id_pesanan' => $id, 'nama_pemesan' => $nama, 'nomor_meja' => $meja,
                'jumlah_item' => $jumlahItem, 'total_harga' => $total,
                'status_pesanan' => $status, 'waktu_pesan' => $waktu,
            ]);

            foreach ($items as [$idMenu, $jumlah, $catatan, $harga]) {
                DetailPesanan::create([
                    'id_pesanan' => $id, 'id_menu' => $idMenu, 'jumlah' => $jumlah,
                    'catatan' => $catatan, 'subtotal' => $jumlah * $harga,
                ]);
            }

            Pembayaran::create([
                'id_pembayaran' => 'B' . str_pad((string) $nomorBayar++, 4, '0', STR_PAD_LEFT),
                'id_pesanan' => $id, 'id_metode' => $metode, 'jumlah_bayar' => $total,
                'status_pembayaran' => $statusBayar,
                'waktu_bayar' => $statusBayar === 'berhasil' ? $waktu : null,
            ]);
        }
    }
}

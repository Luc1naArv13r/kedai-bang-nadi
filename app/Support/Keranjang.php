<?php

namespace App\Support;

use App\Models\Menu;

// Keranjang pelanggan disimpan di session browser (tanpa login dan tanpa tabel database)
class Keranjang
{
    private const KUNCI = 'keranjang';

    public static function semua(): array
    {
        return session(self::KUNCI, []);
    }

    public static function tambah(string $idMenu, int $jumlah, ?string $catatan = null): void
    {
        $k = self::semua();
        $lama = $k[$idMenu]['jumlah'] ?? 0;
        $catatanLama = $k[$idMenu]['catatan'] ?? null;
        $k[$idMenu] = [
            'jumlah'  => min(99, $lama + $jumlah),
            'catatan' => ($catatan !== null && $catatan !== '') ? $catatan : $catatanLama,
        ];
        session([self::KUNCI => $k]);
    }

    public static function ubah(string $idMenu, int $jumlah): void
    {
        $k = self::semua();
        if (isset($k[$idMenu])) {
            $k[$idMenu]['jumlah'] = max(1, min(99, $jumlah));
            session([self::KUNCI => $k]);
        }
    }

    // Kurangi 1; jika sampai 0 menu dikeluarkan dari keranjang
    public static function kurang(string $idMenu): void
    {
        $k = self::semua();
        if (!isset($k[$idMenu])) {
            return;
        }
        $k[$idMenu]['jumlah']--;
        if ($k[$idMenu]['jumlah'] <= 0) {
            unset($k[$idMenu]);
        }
        session([self::KUNCI => $k]);
    }

    public static function jumlahMenu(string $idMenu): int
    {
        return (int) (self::semua()[$idMenu]['jumlah'] ?? 0);
    }

    // Ringkasan untuk bar bawah: jumlah item dan total harga (harga dari database)
    public static function ringkas(): array
    {
        $item = self::item();
        return [
            'jumlah' => (int) array_sum(array_column($item, 'jumlah')),
            'total'  => (int) array_sum(array_column($item, 'subtotal')),
        ];
    }

    public static function hapus(string $idMenu): void
    {
        $k = self::semua();
        unset($k[$idMenu]);
        session([self::KUNCI => $k]);
    }

    public static function kosongkan(): void
    {
        session()->forget(self::KUNCI);
    }

    public static function jumlah(): int
    {
        return (int) array_sum(array_column(self::semua(), 'jumlah'));
    }

    // Daftar item lengkap: harga SELALU diambil dari database, bukan dari browser
    public static function item(): array
    {
        $k = self::semua();
        if (!$k) {
            return [];
        }
        $menu = Menu::whereIn('id_menu', array_keys($k))->get()->keyBy('id_menu');
        $hasil = [];
        foreach ($k as $id => $data) {
            if (!isset($menu[$id])) {
                continue; // menu sudah dihapus pemilik
            }
            $hasil[] = [
                'menu'     => $menu[$id],
                'jumlah'   => $data['jumlah'],
                'catatan'  => $data['catatan'],
                'subtotal' => $data['jumlah'] * $menu[$id]->harga,
            ];
        }
        return $hasil;
    }
}

<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Data contoh (ubah sesuai menu asli kedai)
        $data = [
            ['M101', 'Pecel ayam',  'Paket Lengkap',  20000],
            ['M201', 'Teh manis',   'Minuman',        10000],
            ['MP01', 'Nasi putih',  'Menu Pelengkap',  5000],
        ];
        foreach ($data as [$id, $nama, $kategori, $harga]) {
            Menu::updateOrCreate(['id_menu' => $id], ['nama_menu' => $nama, 'kategori' => $kategori, 'harga' => $harga]);
        }
    }
}

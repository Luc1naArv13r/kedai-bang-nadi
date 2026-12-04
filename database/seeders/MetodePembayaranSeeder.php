<?php

namespace Database\Seeders;

use App\Models\MetodePembayaran;
use Illuminate\Database\Seeder;

class MetodePembayaranSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['MO1', 'QRIS'], ['MO2', 'Tunai'], ['MO3', 'Transfer']] as [$id, $nama]) {
            MetodePembayaran::updateOrCreate(['id_metode' => $id], ['nama_metode' => $nama]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Pemilik;
use Illuminate\Database\Seeder;

class PemilikSeeder extends Seeder
{
    public function run(): void
    {
        // GANTI password ini sebelum dipakai di kedai sungguhan!
        Pemilik::updateOrCreate(
            ['username' => 'pemilik'],
            ['nama' => 'Pemilik Kedai Bang Nadi', 'password' => 'ganti-password-ini']
        );
    }
}

<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Support\Keranjang;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // UC-01 Lihat Daftar Menu. Nomor meja bisa datang dari QR: /?meja=5
    public function index(Request $request)
    {
        $meja = $request->query('meja');
        if ($meja !== null && preg_match('/^[A-Za-z0-9]{1,5}$/', $meja)) {
            session(['meja' => $meja]);
        }

        return view('pelanggan.menu', [
            'menu'     => Menu::orderBy('id_menu')->get()->groupBy('kategori'),
            'kategori' => array_keys(Menu::KATEGORI),
            'keranjang' => Keranjang::semua(),
        ]);
    }

    // UC-02 Lihat Detail Menu
    public function show(Menu $menu)
    {
        return view('pelanggan.detail', compact('menu'));
    }
}

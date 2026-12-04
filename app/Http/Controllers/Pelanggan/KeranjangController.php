<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MetodePembayaran;
use App\Support\Keranjang;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    // UC-03 Pilih Menu
    public function tambah(Request $request)
    {
        $data = $request->validate([
            'id_menu' => ['required', 'exists:menu,id_menu'],
            'jumlah'  => ['required', 'integer', 'min:1', 'max:99'],
            'catatan' => ['nullable', 'string', 'max:100'],
        ], [
            'jumlah.min'  => 'Jumlah minimal 1.',
            'jumlah.max'  => 'Jumlah maksimal 99.',
            'catatan.max' => 'Catatan maksimal 100 karakter.',
        ]);

        Keranjang::tambah($data['id_menu'], (int) $data['jumlah'], $data['catatan'] ?? null);

        return redirect()->route('menu')->with('sukses', 'Menu ditambahkan ke pesanan.');
    }

    // Tombol + dan - (seperti aplikasi pesan-antar): dipanggil lewat JavaScript tanpa memuat ulang halaman
    public function plus(Request $request, Menu $menu)
    {
        Keranjang::tambah($menu->id_menu, 1);
        return $this->balas($request, $menu);
    }

    public function minus(Request $request, Menu $menu)
    {
        Keranjang::kurang($menu->id_menu);
        return $this->balas($request, $menu);
    }

    private function balas(Request $request, Menu $menu)
    {
        $r = Keranjang::ringkas();
        if ($request->expectsJson()) {
            return response()->json([
                'jumlah'       => Keranjang::jumlahMenu($menu->id_menu),
                'jumlah_total' => $r['jumlah'],
                'total'        => $r['total'],
                'total_format' => number_format($r['total'], 0, ',', '.'),
            ]);
        }
        return back();
    }

    public function ubah(Request $request, Menu $menu)
    {
        $data = $request->validate(['jumlah' => ['required', 'integer', 'min:1', 'max:99']]);
        Keranjang::ubah($menu->id_menu, (int) $data['jumlah']);
        return redirect()->route('keranjang');
    }

    public function hapus(Menu $menu)
    {
        Keranjang::hapus($menu->id_menu);
        return redirect()->route('keranjang');
    }

    // Ringkasan pesanan sebelum dikirim
    public function ringkasan()
    {
        $item = Keranjang::item();

        return view('pelanggan.ringkasan', [
            'item'       => $item,
            'jumlahItem' => array_sum(array_column($item, 'jumlah')),
            'total'      => array_sum(array_column($item, 'subtotal')),
            'metode'     => MetodePembayaran::orderBy('id_metode')->get(),
        ]);
    }
}

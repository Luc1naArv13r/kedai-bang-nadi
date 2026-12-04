<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_menu' => ['required', 'string', 'max:50'],
            'kategori'  => ['required', Rule::in(array_keys(Menu::KATEGORI))],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'harga'     => ['required', 'integer', 'min:0', 'max:9999999'],
            'foto'      => ['nullable', 'image', 'max:2048'],
        ];
    }

    private function pesan(): array
    {
        return [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'nama_menu.max'      => 'Nama menu maksimal 50 karakter.',
            'kategori.required'  => 'Kategori wajib dipilih.',
            'harga.required'     => 'Harga wajib diisi.',
            'harga.integer'      => 'Harga harus berupa angka.',
            'foto.image'         => 'File foto harus berupa gambar.',
            'foto.max'           => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    private function simpanFoto(Request $request): ?string
    {
        if (!$request->hasFile('foto')) {
            return null;
        }
        $file = $request->file('foto');
        $nama = uniqid('menu_') . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/menu'), $nama);
        return 'uploads/menu/' . $nama;
    }

    private function hapusFoto(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }

    public function index()
    {
        $menu = Menu::orderBy('kategori')->orderBy('id_menu')->get()->groupBy('kategori');
        return view('admin.menu.index', ['menu' => $menu, 'kategori' => array_keys(Menu::KATEGORI)]);
    }

    public function create()
    {
        return view('admin.menu.form', ['menu' => new Menu(), 'kategori' => array_keys(Menu::KATEGORI)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());
        $data['id_menu'] = Menu::buatId($data['kategori']);
        $data['foto'] = $this->simpanFoto($request);
        Menu::create($data);

        return redirect()->route('admin.menu')->with('sukses', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.form', ['menu' => $menu, 'kategori' => array_keys(Menu::KATEGORI)]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate($this->aturan(), $this->pesan());
        $fotoBaru = $this->simpanFoto($request);
        if ($fotoBaru) {
            $this->hapusFoto($menu->foto);
            $data['foto'] = $fotoBaru;
        } else {
            unset($data['foto']);
        }
        $menu->update($data);

        return redirect()->route('admin.menu')->with('sukses', 'Menu berhasil diubah.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->detailPesanan()->exists()) {
            return back()->with('gagal', 'Menu sudah pernah dipesan sehingga tidak bisa dihapus.');
        }
        $this->hapusFoto($menu->foto);
        $menu->delete();

        return redirect()->route('admin.menu')->with('sukses', 'Menu berhasil dihapus.');
    }
}

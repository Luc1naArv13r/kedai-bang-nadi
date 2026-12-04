<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    // Kategori => awalan ID (M101 = Paket Lengkap, M201 = Minuman, MP01 = Menu Pelengkap)
    public const KATEGORI = [
        'Paket Lengkap'  => 'M1',
        'Menu Pelengkap' => 'MP',
        'Minuman'        => 'M2',
    ];

    protected $table = 'menu';
    protected $primaryKey = 'id_menu';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id_menu', 'nama_menu', 'kategori', 'deskripsi', 'harga', 'foto'];

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_menu', 'id_menu');
    }

    // Membuat ID berikutnya sesuai kategori, mis. M101, M102, MP01, M201
    public static function buatId(string $kategori): string
    {
        $awalan = self::KATEGORI[$kategori];
        $terakhir = static::where('id_menu', 'like', $awalan . '%')->orderBy('id_menu', 'desc')->value('id_menu');
        $nomor = $terakhir ? ((int) substr($terakhir, strlen($awalan))) + 1 : 1;
        return $awalan . str_pad((string) $nomor, 2, '0', STR_PAD_LEFT);
    }
}

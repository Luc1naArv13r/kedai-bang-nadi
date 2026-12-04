<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    public const CREATED_AT = null;          // tabel hanya punya updated_at
    public const UPDATED_AT = 'updated_at';

    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pesanan', 'nama_pemesan', 'nomor_meja', 'jumlah_item',
        'total_harga', 'status_pesanan', 'waktu_pesan',
    ];

    protected $casts = ['waktu_pesan' => 'datetime'];

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function menu()
    {
        return $this->belongsToMany(Menu::class, 'detail_pesanan', 'id_pesanan', 'id_menu')
                    ->withPivot('jumlah', 'catatan', 'subtotal');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    // Membuat ID berikutnya: P0001, P0002, ...
    public static function buatId(): string
    {
        $terakhir = static::orderBy('id_pesanan', 'desc')->value('id_pesanan');
        $nomor = $terakhir ? ((int) substr($terakhir, 1)) + 1 : 1;
        return 'P' . str_pad((string) $nomor, 4, '0', STR_PAD_LEFT);
    }
}

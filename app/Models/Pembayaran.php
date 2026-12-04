<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    public const CREATED_AT = 'created_at';  // tabel hanya punya created_at
    public const UPDATED_AT = null;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pembayaran', 'id_pesanan', 'id_metode', 'jumlah_bayar',
        'status_pembayaran', 'order_id_gateway', 'waktu_bayar',
    ];

    protected $casts = ['waktu_bayar' => 'datetime'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function metode()
    {
        return $this->belongsTo(MetodePembayaran::class, 'id_metode', 'id_metode');
    }

    // Membuat ID berikutnya: B0001, B0002, ...
    public static function buatId(): string
    {
        $terakhir = static::orderBy('id_pembayaran', 'desc')->value('id_pembayaran');
        $nomor = $terakhir ? ((int) substr($terakhir, 1)) + 1 : 1;
        return 'B' . str_pad((string) $nomor, 4, '0', STR_PAD_LEFT);
    }
}

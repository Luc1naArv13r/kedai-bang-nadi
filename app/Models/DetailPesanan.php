<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';
    public $timestamps = false;
    public $incrementing = false;   // kunci gabungan (id_pesanan, id_menu)
    protected $primaryKey = null;

    protected $fillable = ['id_pesanan', 'id_menu', 'jumlah', 'catatan', 'subtotal'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }
}

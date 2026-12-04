<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodePembayaran extends Model
{
    protected $table = 'metode_pembayaran';
    protected $primaryKey = 'id_metode';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['id_metode', 'nama_metode'];

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_metode', 'id_metode');
    }
}

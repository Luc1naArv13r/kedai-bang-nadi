<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pemilik extends Authenticatable
{
    protected $table = 'pemilik';
    protected $primaryKey = 'id_pemilik';

    protected $fillable = ['nama', 'username', 'password'];
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['password' => 'hashed']; // otomatis di-hash saat disimpan
    }

    // Tabel pemilik tidak memakai kolom remember_token
    public function getRememberTokenName()
    {
        return '';
    }
}

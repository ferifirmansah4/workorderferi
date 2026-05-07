<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $table = 'paket';


    protected $fillable = [
        'nama_paket',
        'harga',
        'kecepatan'
    ];


    public function pelanggan()
{
    return $this->hasMany(Pelanggan::class);
}
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    public $timestamps = false;

protected $fillable = [
    'nama_pelanggan',
    'alamat',
    'no_hp',
    'workzone',
    'product',
    'type',
    'latitude',
    'longitude',
    'teknisi_id', 
    'paket_id'     
];

public function teknisi()
{
    return $this->belongsTo(Teknisi::class, 'teknisi_id', 'id');
}

public function paket()
{
    return $this->belongsTo(Paket::class, 'paket_id', 'id');
}

public function transaksi()
{
    return $this->hasOne(Transaksi::class, 'pelanggan_id', 'id_pelanggan');
}
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{

protected $table = 'transaksi';
protected $fillable = [
    'laporan_id',
    'pelanggan_id',
    'paket_id',
    'teknisi_id',
    'tanggal',
    'total',
    'status',
    'metode_pembayaran',
    'status_pembayaran'
];

public function pelanggan() {
    return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'id_pelanggan');
}

public function paket() {
    return $this->belongsTo(Paket::class);
}

public function teknisi() {
    return $this->belongsTo(Teknisi::class);
}

public function laporan()
{
    return $this->belongsTo(Laporan::class);
}
}

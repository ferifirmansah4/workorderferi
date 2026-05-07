<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = [
        'pelanggan_id',
        'teknisi_id',
        'odp_id',
        'panjang_kabel',
        'signal',
        'status_pekerjaan',
        'foto',
        'ttd_pelanggan',
        'ttd_teknisi',
        'biaya'
    ];

public function pelanggan()
{
    return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'id_pelanggan');
}

public function getTotalAttribute()
{
    $hargaKabel = 5000; // harga per meter

    return $this->panjang_kabel * $hargaKabel;
}
    
        public function teknisi()
    {
        return $this->belongsTo(Teknisi::class);
    }

    public function odp()
{
    return $this->belongsTo(Odp::class, 'odp_id');
}

public function transaksi()
{
    return $this->hasOne(Transaksi::class);
}
}
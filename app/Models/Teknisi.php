<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teknisi extends Model
{
    protected $table = 'teknisi';
     protected $primaryKey = 'id';
   protected $fillable = [
    'image',
    'nama_teknisi',
      'no_hp',
    'status',
    'workzone'
];

public function pelanggan()
{
    return $this->hasMany(Pelanggan::class);
}
}

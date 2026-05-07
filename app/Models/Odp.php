<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Odp extends Model
{
    protected $table = 'odp';

    protected $fillable = [
        'nama_odp',
        'sektor',
        'sto_real'
    ];
}

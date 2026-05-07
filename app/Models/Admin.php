<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
protected $table = 'admin';
protected $primaryKey = 'id_admin';
public $incrementing = false;

protected $fillable = [
    'id_admin',
    'username',
    'password',
    'nama'
];
public $timestamps = false;
}

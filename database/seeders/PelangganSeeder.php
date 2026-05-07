<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    public function run()
    {


        DB::table('pelanggan')->insert([
            [
                'nama_pelanggan' => 'Budi Santoso',
                'alamat' => 'Jl. Merdeka No.1',
                'no_hp' => '08123456789',
                'workzone' => 'CCD',
                'product' => 'Indihome',
                'type' => 'Dualband',
                'paket_id' => 1,
                'teknisi_id' => 1,
                'latitude' => -6.914744,
                'longitude' => 107.609810,
            ],
        ]);

    }
}

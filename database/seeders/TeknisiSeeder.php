<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class TeknisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                DB::table('teknisi')->insert([
            [
                'image' => '1774126977.jpg',
                'nama_teknisi' => 'Agus Setiawan',
                'no_hp' => '081234567890',
                'status' => 'Aktif',
                'workzone' => 'UBR',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class PaketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('paket')->insert([
    ['nama_paket'=>'10 Mbps','harga'=>150000,'kecepatan'=>'10 Mbps'],
    ['nama_paket'=>'20 Mbps','harga'=>250000,'kecepatan'=>'20 Mbps'],
    ['nama_paket'=>'50 Mbps','harga'=>400000,'kecepatan'=>'50 Mbps'],
]);
    }
}

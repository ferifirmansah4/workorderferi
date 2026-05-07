<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // ADMIN
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('1234'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // PELANGGAN
        DB::table('users')->updateOrInsert(
            ['email' => 'pelanggan@gmail.com'],
            [
                'name' => 'Pelanggan',
                'password' => bcrypt('1234'),
                'role' => 'pelanggan',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // TEKNISI
        DB::table('users')->updateOrInsert(
            ['email' => 'teknisi@gmail.com'],
            [
                'name' => 'Teknisi',
                'password' => bcrypt('1234'),
                'role' => 'teknisi',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
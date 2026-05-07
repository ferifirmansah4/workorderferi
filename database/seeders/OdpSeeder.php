<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OdpSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_odp' => 'ODP-CCD-FAB', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-CCD-FAQ', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-CCD-FCB', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-CCD-FCE', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-CCD-FCF', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-CCD-FCL', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-LBG-FDA', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-LBG-FDB', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-LBG-FDC', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-UBR-FFA', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-UBR-FFD', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-UBR-FFE', 'sektor' => 'CICADAS 1', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-CCD-FAA', 'sektor' => 'CICADAS 2', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-CCD-FAF', 'sektor' => 'CICADAS 2', 'sto_real' => 'CCD'],
            ['nama_odp' => 'ODP-LBG-FJC', 'sektor' => 'LEMBONG 1', 'sto_real' => 'LBG'],
            ['nama_odp' => 'ODP-LBG-FJB', 'sektor' => 'LEMBONG 1', 'sto_real' => 'LBG'],
            ['nama_odp' => 'ODP-UBR-FAB', 'sektor' => 'UJUNGBERUNG 1', 'sto_real' => 'UBR'],
            ['nama_odp' => 'ODP-UBR-FEA', 'sektor' => 'UJUNGBERUNG 1', 'sto_real' => 'UBR'],
        ];

        DB::table('odp')->insert($data);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;   // <-- TAMBAHKAN INI

class KesehatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kesehatan')->insert([
            [
                'nik' => '3201012309900001',
                'nama' => 'Budi Santoso',
                'riwayat_penyakit' => 'Diabetes',
                'faskes' => 'RSUD Bandung',
                'tahun' => 2023,
            ],
            [
                'nik' => '3201013009900002',
                'nama' => 'Siti Aminah',
                'riwayat_penyakit' => 'Asma',
                'faskes' => 'Puskesmas Merdeka',
                'tahun' => 2022,
            ],
        ]);
    }
}

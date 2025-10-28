<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SpesialisasiDokter;

class SpesialisasiDokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $spesialisasi = ['Dokter Umum', 'Dokter Gigi', 'Dokter Anak', 'Dokter Jantung'];
        foreach ($spesialisasi as $s) {
            SpesialisasiDokter::create(['nama_spesialisasi' => $s]);
        }
    }
}

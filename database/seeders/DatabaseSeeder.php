<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
         // Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // Dokter
        User::create([
            'name' => 'dr. Budi Santoso',
            'email' => 'dokter@example.com',
            'password' => bcrypt('dokter123'),
            'role' => 'dokter',
        ]);

        // Pasien
        User::create([
            'name' => 'Andi Pasien',
            'email' => 'pasien@example.com',
            'password' => bcrypt('pasien123'),
            'role' => 'pasien',
        ]);


        // Memanggil seeder SpesialisasiDokterSeeder
        $this->call([
            SpesialisasiDokterSeeder::class,
        ]);

        
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pasien;

class PasienSeeder extends Seeder {
    public function run(): void
    {
        Pasien::create([
            'nama_pasien' => 'Budi',
            'alamat' => 'Bandung',
            'no_telepon' => '081999999',
            'rumah_sakit_id' => 1
        ]);
    }
}

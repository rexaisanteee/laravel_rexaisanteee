<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RumahSakit;

class RumahSakitSeeder extends Seeder {
    public function run(): void
    {
        RumahSakit::insert([
            [
                'nama_rumah_sakit' => 'RS Harapan',
                'alamat' => 'Jakarta',
                'email' => 'rs@harapan.com',
                'telepon' => '081111111'
            ],
            [
                'nama_rumah_sakit' => 'RS Sejahtera',
                'alamat' => 'Bandung',
                'email' => 'rs@sejahtera.com',
                'telepon' => '082222222'
            ]
        ]);
    }
}

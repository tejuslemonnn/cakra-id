<?php

namespace Database\Seeders;

use App\Models\Petugas;
use Illuminate\Database\Seeder;

class PetugasSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama' => 'Agus Santoso', 'jabatan' => 'Sekretaris Desa', 'telepon' => '0812-3456-7890', 'email' => 'agus@desaceweng.go.id'],
            ['nama' => 'Siti Rahayu',  'jabatan' => 'Operator Arsip',  'telepon' => '0813-2345-6789', 'email' => 'siti@desaceweng.go.id'],
            ['nama' => 'Budi Pratama',  'jabatan' => 'Staf TU',         'telepon' => '0814-1234-5678', 'email' => 'budi@desaceweng.go.id'],
        ];

        foreach ($items as $item) {
            Petugas::updateOrCreate(['nama' => $item['nama']], [...$item, 'aktif' => true]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Arsip;
use Illuminate\Database\Seeder;

class ArsipSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['nomor_arsip' => 'ARK/2026/DS-112', 'jenis' => 'Surat Keterangan Domisili',         'kategori' => 'Arsip Aktif', 'pemohon_nama' => 'Ahmad Fauzi',     'tanggal' => '2026-05-15', 'petugas' => 'Agus Santoso'],
            ['nomor_arsip' => 'ARK/2026/DS-111', 'jenis' => 'Surat Keterangan Penghasilan',      'kategori' => 'Arsip Aktif', 'pemohon_nama' => 'Siti Rahayu',     'tanggal' => '2026-05-14', 'petugas' => 'Siti Rahayu'],
            ['nomor_arsip' => 'ARK/2026/DS-110', 'jenis' => 'Surat Pengantar KTP',               'kategori' => 'Arsip Aktif', 'pemohon_nama' => 'Budi Santoso',    'tanggal' => '2026-05-13', 'petugas' => 'Agus Santoso'],
            ['nomor_arsip' => 'ARK/2026/DS-109', 'jenis' => 'Surat Keterangan Tidak Mampu',      'kategori' => 'Arsip Aktif', 'pemohon_nama' => 'Dewi Lestari',    'tanggal' => '2026-05-12', 'petugas' => 'Budi Pratama'],
            ['nomor_arsip' => 'ARK/2026/DS-108', 'jenis' => 'Surat Pengantar SKCK',              'kategori' => 'Arsip Aktif', 'pemohon_nama' => 'Rudi Hartono',    'tanggal' => '2026-05-11', 'petugas' => 'Agus Santoso'],
            ['nomor_arsip' => 'ARK/2026/DS-107', 'jenis' => 'Surat Tanah / Girik',               'kategori' => 'Arsip Vital', 'pemohon_nama' => 'Sri Mulyati',     'tanggal' => '2026-05-10', 'petugas' => 'Budi Pratama'],
            ['nomor_arsip' => 'ARK/2026/DS-106', 'jenis' => 'Surat Pengantar Kartu Keluarga',    'kategori' => 'Arsip Aktif', 'pemohon_nama' => 'Hendra Wijaya',   'tanggal' => '2026-05-09', 'petugas' => 'Siti Rahayu'],
            ['nomor_arsip' => 'ARK/2026/DS-105', 'jenis' => 'Surat Keterangan Usaha',            'kategori' => 'Arsip Aktif', 'pemohon_nama' => 'Yuni Astuti',     'tanggal' => '2026-05-08', 'petugas' => 'Agus Santoso'],
            ['nomor_arsip' => 'ARK/2026/DS-104', 'jenis' => 'Laporan APBDes 2026',               'kategori' => 'Arsip Vital', 'pemohon_nama' => 'Pemerintah Desa', 'tanggal' => '2026-01-01', 'petugas' => 'Agus Santoso'],

            // > 2 tahun → otomatis berpindah ke kategori Arsip Inaktif
            ['nomor_arsip' => 'ARK/2023/DS-098', 'jenis' => 'Surat Keterangan Penghasilan',      'kategori' => 'Arsip Aktif', 'pemohon_nama' => 'Agung Purnomo',   'tanggal' => '2023-12-15', 'petugas' => 'Agus Santoso'],
            ['nomor_arsip' => 'ARK/2023/DS-097', 'jenis' => 'Surat Pengantar Nikah',             'kategori' => 'Arsip Aktif', 'pemohon_nama' => 'Eko Prasetyo',    'tanggal' => '2023-06-28', 'petugas' => 'Budi Pratama'],

            // > 5 tahun → status Kadaluarsa
            ['nomor_arsip' => 'ARK/2020/DS-014', 'jenis' => 'Surat Keterangan Domisili',         'kategori' => 'Arsip Aktif', 'pemohon_nama' => 'Rina Kusuma',     'tanggal' => '2020-04-12', 'petugas' => 'Siti Rahayu'],
        ];

        foreach ($samples as $s) {
            $arsip = Arsip::factory()->create([
                'nomor_arsip' => $s['nomor_arsip'],
                'jenis' => $s['jenis'],
                'kategori' => $s['kategori'],
                'status' => 'Aktif',
                'pemohon_nama' => $s['pemohon_nama'],
                'tanggal_pembuatan' => $s['tanggal'],
                'masa_berlaku' => $s['kategori'] === 'Arsip Vital'
                    ? null
                    : date('Y-m-d', strtotime($s['tanggal'].' +1 year')),
                'petugas' => $s['petugas'],
            ]);

            $arsip->refreshLifecycleStatus()->save();
        }

        Arsip::factory()->count(15)->create()->each(
            fn (Arsip $a) => $a->refreshLifecycleStatus()->save()
        );
    }
}

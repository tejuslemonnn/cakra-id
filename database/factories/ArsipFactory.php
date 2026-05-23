<?php

namespace Database\Factories;

use App\Models\Arsip;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Arsip>
 */
class ArsipFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenisList = [
            'Surat Keterangan Domisili',
            'Surat Keterangan Penghasilan',
            'Surat Keterangan Tidak Mampu',
            'Surat Pengantar KTP',
            'Surat Pengantar Kartu Keluarga',
            'Surat Keterangan Kelahiran',
            'Surat Keterangan Kematian',
            'Surat Pengantar Nikah',
            'Surat Keterangan Usaha',
            'Surat Pengantar SKCK',
            'Surat Tanah / Girik',
        ];

        $kategori = $this->faker->randomElement(['Arsip Vital', 'Arsip Aktif', 'Arsip Inaktif']);
        $status = 'Aktif';
        $tanggal = Carbon::instance($this->faker->dateTimeBetween('-3 years', 'now'));
        $nomorUrut = $this->faker->unique()->numberBetween(1, 9999);

        return [
            'nomor_arsip' => sprintf('ARK/%s/DS-%03d', $tanggal->format('Y'), $nomorUrut),
            'jenis' => $this->faker->randomElement($jenisList),
            'kategori' => $kategori,
            'status' => $status,
            'pemohon_nama' => $this->faker->name(),
            'pemohon_nik' => $this->faker->numerify('351801##########'),
            'pemohon_telp' => $this->faker->numerify('08##-####-####'),
            'pemohon_alamat' => $this->faker->address(),
            'pemohon_rt' => 'RT '.str_pad((string) $this->faker->numberBetween(1, 9), 3, '0', STR_PAD_LEFT),
            'pemohon_rw' => 'RW '.str_pad((string) $this->faker->numberBetween(1, 5), 3, '0', STR_PAD_LEFT),
            'keperluan' => $this->faker->randomElement([
                'Pengajuan Beasiswa', 'Lamaran Kerja', 'Administrasi Bank',
                'Keperluan Sekolah', 'Pengajuan Bansos',
            ]),
            'petugas' => $this->faker->randomElement(['Agus Santoso', 'Siti Rahayu', 'Budi Pratama']),
            'catatan' => $this->faker->optional()->sentence(),
            'tanggal_pembuatan' => $tanggal->toDateString(),
            'masa_berlaku' => $kategori === 'Arsip Vital'
                ? null
                : $tanggal->copy()->addYear()->toDateString(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Petugas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Petugas>
 */
class PetugasFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'jabatan' => $this->faker->randomElement(['Sekretaris Desa', 'Kepala Dusun', 'Operator Arsip', 'Staf TU']),
            'telepon' => $this->faker->numerify('08##-####-####'),
            'email' => $this->faker->unique()->safeEmail(),
            'aktif' => true,
        ];
    }
}

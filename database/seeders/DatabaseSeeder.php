<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'Cewengdesa@gmail.com'],
            [
                'name' => 'Admin Ceweng',
                'password' => Hash::make('88888888333'),
                'email_verified_at' => now(),
            ],
        );

        $this->call([
            PetugasSeeder::class,
            ArsipSeeder::class,
        ]);
    }
}

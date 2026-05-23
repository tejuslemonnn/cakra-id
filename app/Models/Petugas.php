<?php

namespace App\Models;

use Database\Factories\PetugasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama', 'jabatan', 'telepon', 'email', 'aktif'])]
class Petugas extends Model
{
    /** @use HasFactory<PetugasFactory> */
    use HasFactory;

    protected $table = 'petugas';

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }
}

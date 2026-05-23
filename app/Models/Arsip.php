<?php

namespace App\Models;

use Database\Factories\ArsipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

#[Fillable([
    'nomor_arsip', 'jenis', 'kategori', 'status',
    'pemohon_nama', 'pemohon_nik', 'pemohon_telp', 'pemohon_alamat',
    'pemohon_rt', 'pemohon_rw', 'keperluan', 'petugas', 'catatan',
    'tanggal_pembuatan', 'masa_berlaku', 'aktif_until', 'inaktif_until',
    'file_path', 'file_name', 'file_size', 'file_mime',
])]
class Arsip extends Model
{
    /** @use HasFactory<ArsipFactory> */
    use HasFactory;

    public const RETENSI_AKTIF_TAHUN = 2;

    public const RETENSI_INAKTIF_TAHUN = 3;

    protected function casts(): array
    {
        return [
            'tanggal_pembuatan' => 'date',
            'masa_berlaku' => 'date',
            'aktif_until' => 'date',
            'inaktif_until' => 'date',
            'file_size' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $arsip): void {
            $arsip->applyRetentionDates();
        });

        static::updating(function (self $arsip): void {
            if ($arsip->isDirty(['tanggal_pembuatan', 'kategori'])) {
                $arsip->applyRetentionDates();
            }
        });
    }

    public function applyRetentionDates(): void
    {
        if ($this->kategori === 'Arsip Vital' || ! $this->tanggal_pembuatan) {
            return;
        }

        $tanggal = $this->tanggal_pembuatan instanceof Carbon
            ? $this->tanggal_pembuatan
            : Carbon::parse($this->tanggal_pembuatan);

        $this->aktif_until ??= $tanggal->copy()->addYears(self::RETENSI_AKTIF_TAHUN);
        $this->inaktif_until ??= $tanggal->copy()
            ->addYears(self::RETENSI_AKTIF_TAHUN + self::RETENSI_INAKTIF_TAHUN);
    }

    public function refreshLifecycleStatus(): self
    {
        if ($this->kategori === 'Arsip Vital') {
            return $this;
        }

        $today = Carbon::today();

        if ($this->inaktif_until && $today->greaterThan($this->inaktif_until)) {
            $this->status = 'Kadaluarsa';
            $this->kategori = 'Arsip Inaktif';
        } elseif ($this->aktif_until && $today->greaterThan($this->aktif_until)) {
            $this->kategori = 'Arsip Inaktif';
        }

        return $this;
    }
}

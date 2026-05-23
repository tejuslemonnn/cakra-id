<?php

use App\Models\Arsip;
use Illuminate\Support\Carbon;

it('mengisi aktif_until dan inaktif_until otomatis untuk arsip aktif', function () {
    $arsip = new Arsip([
        'kategori' => 'Arsip Aktif',
        'tanggal_pembuatan' => '2025-01-15',
    ]);

    $arsip->applyRetentionDates();

    expect($arsip->aktif_until?->toDateString())->toBe('2027-01-15');
    expect($arsip->inaktif_until?->toDateString())->toBe('2030-01-15');
});

it('tidak mengisi tanggal retensi untuk arsip vital', function () {
    $arsip = new Arsip([
        'kategori' => 'Arsip Vital',
        'tanggal_pembuatan' => '2025-01-15',
    ]);

    $arsip->applyRetentionDates();

    expect($arsip->aktif_until)->toBeNull();
    expect($arsip->inaktif_until)->toBeNull();
});

it('berpindah menjadi inaktif setelah dua tahun', function () {
    Carbon::setTestNow('2028-02-01');

    $arsip = new Arsip([
        'kategori' => 'Arsip Aktif',
        'status' => 'Aktif',
        'tanggal_pembuatan' => '2025-01-15',
    ]);
    $arsip->applyRetentionDates();
    $arsip->refreshLifecycleStatus();

    expect($arsip->kategori)->toBe('Arsip Inaktif');
    expect($arsip->status)->toBe('Aktif');

    Carbon::setTestNow();
});

it('berstatus kadaluarsa setelah masa inaktif berakhir', function () {
    Carbon::setTestNow('2031-02-01');

    $arsip = new Arsip([
        'kategori' => 'Arsip Aktif',
        'status' => 'Aktif',
        'tanggal_pembuatan' => '2025-01-15',
    ]);
    $arsip->applyRetentionDates();
    $arsip->refreshLifecycleStatus();

    expect($arsip->status)->toBe('Kadaluarsa');
    expect($arsip->kategori)->toBe('Arsip Inaktif');

    Carbon::setTestNow();
});

it('tidak mengubah status arsip vital meski sudah lama', function () {
    Carbon::setTestNow('2040-01-01');

    $arsip = new Arsip([
        'kategori' => 'Arsip Vital',
        'status' => 'Aktif',
        'tanggal_pembuatan' => '2020-01-01',
    ]);
    $arsip->applyRetentionDates();
    $arsip->refreshLifecycleStatus();

    expect($arsip->kategori)->toBe('Arsip Vital');
    expect($arsip->status)->toBe('Aktif');

    Carbon::setTestNow();
});

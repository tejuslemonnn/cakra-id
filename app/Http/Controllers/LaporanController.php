<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): Response
    {
        $tahun = (int) $request->integer('tahun', (int) now()->year);

        return Inertia::render('Cakra/Laporan', [
            'tahun' => $tahun,
            'tahunTersedia' => $this->availableYears(),
            'ringkasan' => $this->ringkasan($tahun),
            'monthly' => $this->monthlyChart($tahun),
            'perKategori' => $this->perKategori($tahun),
            'topSurat' => $this->topSuratBulanan($tahun),
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $tahun = (int) $request->integer('tahun', (int) now()->year);
        $arsips = Arsip::query()
            ->whereYear('tanggal_pembuatan', $tahun)
            ->orderBy('tanggal_pembuatan')
            ->get();

        $filename = "laporan-arsip-{$tahun}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($arsips) {
            $out = fopen('php://output', 'w');
            // BOM agar Excel benar membaca UTF-8
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'No. Arsip', 'Jenis', 'Kategori', 'Status',
                'Pemohon', 'NIK', 'Petugas',
                'Tanggal Pembuatan', 'Masa Berlaku',
                'Aktif Hingga', 'Inaktif Hingga (Kadaluarsa)',
            ]);

            foreach ($arsips as $a) {
                fputcsv($out, [
                    $a->nomor_arsip,
                    $a->jenis,
                    $a->kategori,
                    $a->status,
                    $a->pemohon_nama,
                    $a->pemohon_nik,
                    $a->petugas,
                    optional($a->tanggal_pembuatan)->toDateString(),
                    optional($a->masa_berlaku)->toDateString(),
                    optional($a->aktif_until)->toDateString(),
                    optional($a->inaktif_until)->toDateString(),
                ]);
            }

            fclose($out);
        }, HttpResponse::HTTP_OK, $headers);
    }

    public function exportPdf(Request $request): HttpResponse
    {
        $tahun = (int) $request->integer('tahun', (int) now()->year);

        $arsips = Arsip::query()
            ->whereYear('tanggal_pembuatan', $tahun)
            ->orderBy('tanggal_pembuatan')
            ->get();

        $html = view('laporan.pdf', [
            'tahun' => $tahun,
            'arsips' => $arsips,
            'ringkasan' => $this->ringkasan($tahun),
            'monthly' => $this->monthlyChart($tahun),
            'perKategori' => $this->perKategori($tahun),
        ])->render();

        return response($html, HttpResponse::HTTP_OK, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    /**
     * @return array<int, int>
     */
    private function availableYears(): array
    {
        $years = Arsip::query()
            ->selectRaw('YEAR(tanggal_pembuatan) as y')
            ->distinct()
            ->orderByDesc('y')
            ->pluck('y')
            ->map(fn ($y) => (int) $y)
            ->all();

        if (empty($years)) {
            $years = [(int) now()->year];
        }

        return $years;
    }

    /**
     * @return array<string, mixed>
     */
    private function ringkasan(int $tahun): array
    {
        $base = Arsip::query()->whereYear('tanggal_pembuatan', $tahun);

        return [
            'total' => (clone $base)->count(),
            'aktif' => (clone $base)->where('status', 'Aktif')->count(),
            'kadaluarsa' => (clone $base)->where('status', 'Kadaluarsa')->count(),
            'pemohon_unik' => (clone $base)->distinct('pemohon_nama')->count('pemohon_nama'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function monthlyChart(int $tahun): array
    {
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $counts = array_fill(0, 12, 0);

        $rows = Arsip::query()
            ->selectRaw('MONTH(tanggal_pembuatan) as bulan, COUNT(*) as total')
            ->whereYear('tanggal_pembuatan', $tahun)
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        foreach ($rows as $bulan => $total) {
            $idx = ((int) $bulan) - 1;
            if ($idx >= 0 && $idx < 12) {
                $counts[$idx] = (int) $total;
            }
        }

        return [
            'labels' => $labels,
            'values' => $counts,
        ];
    }

    /**
     * @return array<string, int>
     */
    private function perKategori(int $tahun): array
    {
        return [
            'vital' => Arsip::query()->whereYear('tanggal_pembuatan', $tahun)->where('kategori', 'Arsip Vital')->count(),
            'aktif' => Arsip::query()->whereYear('tanggal_pembuatan', $tahun)->where('kategori', 'Arsip Aktif')->count(),
            'inaktif' => Arsip::query()->whereYear('tanggal_pembuatan', $tahun)->where('kategori', 'Arsip Inaktif')->count(),
        ];
    }

    /**
     * Top 5 jenis surat per bulan untuk tahun yang dipilih.
     * Index ke-0 = Januari, ke-11 = Desember.
     *
     * @return array<int, array<int, array{name: string, total: int}>>
     */
    private function topSuratBulanan(int $tahun): array
    {
        $result = array_fill(0, 12, []);

        $rows = Arsip::query()
            ->selectRaw('MONTH(tanggal_pembuatan) as bulan, jenis, COUNT(*) as total')
            ->whereYear('tanggal_pembuatan', $tahun)
            ->groupBy('bulan', 'jenis')
            ->orderByDesc('total')
            ->get();

        $grouped = [];
        foreach ($rows as $row) {
            $idx = ((int) $row->bulan) - 1;
            $grouped[$idx][] = [
                'name' => $row->jenis,
                'total' => (int) $row->total,
            ];
        }

        foreach ($grouped as $idx => $list) {
            $result[$idx] = array_slice($list, 0, 5);
        }

        return $result;
    }
}

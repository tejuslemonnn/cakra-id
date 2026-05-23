<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();

        $monthlyChart = $this->monthlyChart((int) $today->year);

        return Inertia::render('Cakra/Dashboard', [
            'stats' => [
                'total' => Arsip::count(),
                'baru_bulan_ini' => Arsip::whereDate('created_at', '>=', $monthStart)->count(),
                'aktif' => Arsip::where('status', 'Aktif')->count(),
                'kadaluarsa' => Arsip::where('status', 'Kadaluarsa')->count(),
                'pemohon' => Arsip::distinct('pemohon_nama')->count('pemohon_nama'),
            ],
            'perKategori' => [
                'vital' => Arsip::where('kategori', 'Arsip Vital')->count(),
                'aktif' => Arsip::where('kategori', 'Arsip Aktif')->count(),
                'inaktif' => Arsip::where('kategori', 'Arsip Inaktif')->count(),
            ],
            'recent' => Arsip::orderByDesc('tanggal_pembuatan')
                ->orderByDesc('id')
                ->limit(5)
                ->get(['id', 'nomor_arsip', 'jenis', 'pemohon_nama', 'tanggal_pembuatan', 'status', 'kategori']),
            'monthlyChart' => $monthlyChart,
            'tahunSekarang' => (int) $today->year,
        ]);
    }

    private function monthlyChart(int $year): array
    {
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $counts = array_fill(0, 12, 0);

        $rows = Arsip::selectRaw('MONTH(tanggal_pembuatan) as bulan, COUNT(*) as total')
            ->whereYear('tanggal_pembuatan', $year)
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
}

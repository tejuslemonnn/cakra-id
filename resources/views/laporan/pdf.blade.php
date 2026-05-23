<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Arsip {{ $tahun }} — CAKRA.ID</title>
    <style>
        @page { size: A4 portrait; margin: 18mm 14mm; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, Arial, sans-serif;
            color: #0a1a0f;
            font-size: 12px;
            line-height: 1.5;
        }
        h1, h2, h3 { margin: 0; }
        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #1a4f30;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .head-left { display: flex; align-items: center; gap: 14px; }
        .head-logo { width: 56px; height: 56px; object-fit: contain; }
        .brand { color: #1a4f30; }
        .brand h1 { font-size: 18px; font-weight: 700; letter-spacing: 0.5px; }
        .brand small { color: #5a7a65; font-size: 11px; }
        .meta { text-align: right; color: #5a7a65; font-size: 11px; }
        .stats {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }
        .stat {
            flex: 1;
            border: 1px solid #d6e8dc;
            border-radius: 6px;
            padding: 10px 12px;
        }
        .stat-num { font-size: 22px; font-weight: 700; color: #1a4f30; }
        .stat-lbl { color: #5a7a65; font-size: 10px; text-transform: uppercase; letter-spacing: 0.6px; }
        h2.section {
            font-size: 13px;
            font-weight: 700;
            margin: 18px 0 8px;
            padding-bottom: 4px;
            border-bottom: 1px solid #eaf4ee;
            color: #1a4f30;
        }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td {
            border: 1px solid #d6e8dc;
            padding: 6px 8px;
            text-align: left;
            font-size: 10.5px;
            vertical-align: top;
        }
        th { background: #eef9f3; color: #1a4f30; text-transform: uppercase; font-size: 9.5px; letter-spacing: 0.4px; }
        .nomor { font-family: monospace; font-size: 10px; color: #216640; }
        .kategori-vital { color: #8b1e1e; font-weight: 600; }
        .kategori-aktif { color: #1a4f30; font-weight: 600; }
        .kategori-inaktif { color: #134d7a; font-weight: 600; }
        .status-aktif { color: #1a4f30; }
        .status-kadaluarsa { color: #8b1e1e; font-weight: 600; }
        .footer {
            margin-top: 24px;
            padding-top: 8px;
            border-top: 1px solid #eaf4ee;
            color: #5a7a65;
            font-size: 10px;
            text-align: center;
        }
        .row-chart {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 4px;
            margin-bottom: 12px;
        }
        .row-chart .cell {
            border: 1px solid #d6e8dc;
            border-radius: 4px;
            padding: 6px 4px;
            text-align: center;
            font-size: 10px;
        }
        .row-chart .cell .v { font-weight: 700; color: #1a4f30; font-size: 13px; }
        .row-chart .cell .m { color: #5a7a65; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; }
        @media print {
            .no-print { display: none; }
        }
        .print-btn {
            position: fixed;
            top: 12px;
            right: 12px;
            padding: 8px 16px;
            background: #1a4f30;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>

    <div class="head">
        <div class="head-left">
            <img src="{{ asset('image/logo-diwek.jpeg') }}" alt="Logo Kab. Jombang" class="head-logo">
            <div class="brand">
                <h1>LAPORAN ARSIP DINAMIS — {{ $tahun }}</h1>
                <small>CAKRA.ID · Desa Ceweng, Kec. Diwek, Kab. Jombang</small>
            </div>
        </div>
        <div class="meta">
            Dicetak: {{ now()->locale('id')->translatedFormat('d F Y H:i') }}<br>
            Periode: 1 Jan – 31 Des {{ $tahun }}
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-num">{{ $ringkasan['total'] }}</div>
            <div class="stat-lbl">Total Arsip</div>
        </div>
        <div class="stat">
            <div class="stat-num">{{ $ringkasan['aktif'] }}</div>
            <div class="stat-lbl">Status Aktif</div>
        </div>
        <div class="stat">
            <div class="stat-num">{{ $ringkasan['kadaluarsa'] }}</div>
            <div class="stat-lbl">Status Kadaluarsa</div>
        </div>
        <div class="stat">
            <div class="stat-num">{{ $ringkasan['pemohon_unik'] }}</div>
            <div class="stat-lbl">Pemohon Unik</div>
        </div>
    </div>

    <h2 class="section">Distribusi Bulanan</h2>
    <div class="row-chart">
        @foreach ($monthly['values'] as $idx => $val)
            <div class="cell">
                <div class="v">{{ $val }}</div>
                <div class="m">{{ $monthly['labels'][$idx] }}</div>
            </div>
        @endforeach
    </div>

    <h2 class="section">Distribusi Kategori</h2>
    <table>
        <thead>
            <tr><th>Kategori</th><th>Jumlah</th></tr>
        </thead>
        <tbody>
            <tr><td class="kategori-vital">Arsip Vital</td><td>{{ $perKategori['vital'] }}</td></tr>
            <tr><td class="kategori-aktif">Arsip Aktif</td><td>{{ $perKategori['aktif'] }}</td></tr>
            <tr><td class="kategori-inaktif">Arsip Inaktif</td><td>{{ $perKategori['inaktif'] }}</td></tr>
        </tbody>
    </table>

    <h2 class="section">Daftar Arsip ({{ $arsips->count() }} entri)</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 90px">No. Arsip</th>
                <th>Jenis</th>
                <th>Pemohon</th>
                <th style="width: 70px">Kategori</th>
                <th style="width: 50px">Status</th>
                <th style="width: 70px">Tanggal</th>
                <th style="width: 70px">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($arsips as $a)
                <tr>
                    <td class="nomor">{{ $a->nomor_arsip }}</td>
                    <td>{{ $a->jenis }}</td>
                    <td>{{ $a->pemohon_nama }}</td>
                    <td class="kategori-{{ \Illuminate\Support\Str::slug(strtolower(str_replace('Arsip ', '', $a->kategori))) }}">{{ $a->kategori }}</td>
                    <td class="status-{{ strtolower($a->status) }}">{{ $a->status }}</td>
                    <td>{{ optional($a->tanggal_pembuatan)->format('d/m/Y') }}</td>
                    <td>{{ $a->petugas }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center; color: #5a7a65; padding: 16px">Belum ada data arsip pada tahun {{ $tahun }}.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        CAKRA.ID · Sistem Kearsipan Dinamis Desa Ceweng · Dokumen otomatis — sah tanpa tanda tangan
    </div>

    <script>
        window.addEventListener('load', () => setTimeout(() => window.print(), 300));
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekapitulasi Status Gizi - {{ $bulan->translatedFormat('F Y') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { padding: 20px; color: #333; }

        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .page-container { box-shadow: none; border: none; }
        }

        .page-container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .kop-surat h2 { font-size: 1.3rem; font-weight: 700; text-transform: uppercase; margin-bottom: 2px; }
        .kop-surat h3 { font-size: 1rem; font-weight: 600; margin-bottom: 2px; }
        .kop-surat p { font-size: 0.8rem; color: #555; }

        .laporan-title {
            text-align: center;
            margin-bottom: 20px;
        }
        .laporan-title h4 { font-size: 1.1rem; font-weight: 700; text-decoration: underline; margin-bottom: 5px; }
        .laporan-title p { font-size: 0.85rem; color: #555; }

        table { width: 100%; border-collapse: collapse; font-size: 0.8rem; margin-bottom: 20px; }
        th, td { border: 1px solid #bbb; padding: 8px 10px; text-align: center; }
        th { background: #f0f4ff; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; }
        td.text-left { text-align: left; }
        tr:nth-child(even) { background: #fafbff; }
        .total-row { background: #e8eaf6 !important; font-weight: 700; }

        .ttd-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            font-size: 0.85rem;
        }
        .ttd-box { text-align: center; width: 200px; }
        .ttd-box .line { border-bottom: 1px solid #333; margin-top: 60px; margin-bottom: 5px; }

        .btn-action {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 10px 20px; border: none; border-radius: 8px;
            font-size: 0.9rem; font-weight: 600; cursor: pointer;
            text-decoration: none; color: #fff;
        }
        .btn-print { background: #1a237e; }
        .btn-print:hover { background: #283593; }
        .btn-back { background: #666; }
        .btn-back:hover { background: #555; }
    </style>
</head>
<body>
    <div class="no-print" style="text-align:center;margin-bottom:20px;">
        @php $prefix = auth()->user()->role === 'admin' ? 'admin' : 'guru'; @endphp
        <a href="{{ route($prefix . '.laporan.index') }}" class="btn-action btn-back">← Kembali</a>
        <button onclick="window.print()" class="btn-action btn-print">🖨️ Cetak</button>
    </div>

    <div class="page-container">
        <div class="kop-surat">
            <h2>SD Negeri 19 Pedada</h2>
            <h3>Sistem Informasi Gizi Siswa (SI-GIZI)</h3>
            <p>Jl. Pancasila, Pedada, Kec. Tlk. Keramat, Kabupaten Sambas, Kalimantan Barat 79465</p>
            <p>Telp. (022) 123-4567 | Email: admin@sdsejahtera.sch.id</p>
        </div>

        <div class="laporan-title">
            <h4>REKAPITULASI STATUS GIZI SISWA</h4>
            <p>Periode: {{ $bulan->translatedFormat('F Y') }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:35px;">No</th>
                    <th style="text-align:left;">Kelas</th>
                    <th>Jml Siswa</th>
                    <th>Terukur</th>
                    <th style="background:#e8f5e9;">Gizi Baik</th>
                    <th style="background:#fff3e0;">Gizi Kurang</th>
                    <th style="background:#ffebee;">Gizi Buruk</th>
                    <th style="background:#e3f2fd;">Gizi Lebih</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $no = 1;
                    $totSiswa = 0; $totUkur = 0;
                    $totBaik = 0; $totKurang = 0; $totBuruk = 0; $totLebih = 0;
                @endphp
                @foreach($rekap as $r)
                @php
                    $totSiswa += $r['total_siswa'];
                    $totUkur += $r['terukur'];
                    $totBaik += $r['baik'];
                    $totKurang += $r['kurang'];
                    $totBuruk += $r['buruk'];
                    $totLebih += $r['lebih'];
                @endphp
                <tr>
                    <td>{{ $no++ }}</td>
                    <td class="text-left">{{ $r['kelas']->nama_kelas }}</td>
                    <td>{{ $r['total_siswa'] }}</td>
                    <td>{{ $r['terukur'] }}</td>
                    <td><strong style="color:#2e7d32;">{{ $r['baik'] }}</strong></td>
                    <td><strong style="color:#e65100;">{{ $r['kurang'] }}</strong></td>
                    <td><strong style="color:#c62828;">{{ $r['buruk'] }}</strong></td>
                    <td><strong style="color:#1565c0;">{{ $r['lebih'] }}</strong></td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="2" style="text-align:right;">TOTAL</td>
                    <td>{{ $totSiswa }}</td>
                    <td>{{ $totUkur }}</td>
                    <td style="color:#2e7d32;">{{ $totBaik }}</td>
                    <td style="color:#e65100;">{{ $totKurang }}</td>
                    <td style="color:#c62828;">{{ $totBuruk }}</td>
                    <td style="color:#1565c0;">{{ $totLebih }}</td>
                </tr>
            </tbody>
        </table>

        @if($totUkur > 0)
        <div style="font-size:0.85rem;margin-bottom:15px;">
            <strong>Persentase:</strong>
            Gizi Baik {{ round($totBaik/$totUkur*100, 1) }}% |
            Gizi Kurang {{ round($totKurang/$totUkur*100, 1) }}% |
            Gizi Buruk {{ round($totBuruk/$totUkur*100, 1) }}% |
            Gizi Lebih/Obesitas {{ round($totLebih/$totUkur*100, 1) }}%
        </div>
        @endif

        <div class="ttd-section">
            <div class="ttd-box">
                <p>Mengetahui,</p>
                <p><strong>Kepala Sekolah</strong></p>
                <div class="line"></div>
                <p>NIP. _______________</p>
            </div>
            <div class="ttd-box">
                <p>Pedada, {{ now()->translatedFormat('d F Y') }}</p>
                <p><strong>Admin SI-GIZI</strong></p>
                <div class="line"></div>
                <p>{{ auth()->user()->name }}</p>
            </div>
        </div>
    </div>
</body>
</html>

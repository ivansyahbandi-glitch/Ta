<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Presensi Siswa - {{ $kelas->nama_kelas }} - {{ $bulan->translatedFormat('F Y') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { padding: 20px; color: #333; }

        @media print {
            .no-print { display: none !important; }
            body { padding: 0; font-size: 9px; }
            .page-container { box-shadow: none; border: none; padding: 15px; }
            table { font-size: 7px; }
            th, td { padding: 2px 3px; }
        }

        .page-container {
            max-width: 1200px;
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

        .info-box {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.85rem;
        }

        .legend {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 0.75rem;
            flex-wrap: wrap;
        }
        .legend-item { display: flex; align-items: center; gap: 4px; }
        .legend-box { width: 18px; height: 18px; border-radius: 3px; display: inline-block; }

        table { width: 100%; border-collapse: collapse; font-size: 0.7rem; margin-bottom: 20px; }
        th, td { border: 1px solid #bbb; padding: 4px 3px; text-align: center; }
        th { background: #f0f4ff; font-weight: 600; font-size: 0.65rem; }
        .nama-col { text-align: left; white-space: nowrap; min-width: 140px; font-size: 0.75rem; }
        .day-col { width: 28px; min-width: 28px; }

        .st-h { background: #c8e6c9; color: #1b5e20; font-weight: 700; }
        .st-ss { background: #fff3e0; color: #e65100; font-weight: 700; }
        .st-sb { background: #ffcdd2; color: #b71c1c; font-weight: 700; }
        .st-tm { background: #e0e0e0; color: #424242; font-weight: 700; }
        .st-none { background: #fafafa; color: #ccc; }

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

        .summary-cards {
            display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;
        }
        .summary-card {
            flex: 1; min-width: 120px;
            padding: 10px 15px; border-radius: 8px; text-align: center;
        }
        .summary-card .num { font-size: 1.5rem; font-weight: 700; }
        .summary-card .lbl { font-size: 0.7rem; font-weight: 500; }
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
            <h4>LAPORAN RIWAYAT PRESENSI MAKAN PER SISWA</h4>
            <p>Periode: {{ $bulan->translatedFormat('F Y') }}</p>
        </div>

        <div class="info-box">
            <div><strong>Kelas:</strong> {{ $kelas->nama_kelas }}</div>
            <div><strong>Wali Kelas:</strong> {{ $kelas->wali_kelas ?? '-' }}</div>
            <div><strong>Jumlah Siswa:</strong> {{ $grid->count() }}</div>
        </div>

        <div class="legend">
            <div class="legend-item"><span class="legend-box st-h"></span> H = Habis</div>
            <div class="legend-item"><span class="legend-box st-ss"></span> SS = Sisa Sedikit</div>
            <div class="legend-item"><span class="legend-box st-sb"></span> SB = Sisa Banyak</div>
            <div class="legend-item"><span class="legend-box st-tm"></span> TM = Tidak Makan</div>
            <div class="legend-item"><span class="legend-box st-none"></span> - = Tidak Ada Data</div>
        </div>

        <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th style="width:30px;">No</th>
                    <th class="nama-col">Nama Siswa</th>
                    @foreach($tanggalList as $tgl)
                        <th class="day-col">{{ $tgl->format('d') }}</th>
                    @endforeach
                    <th>H</th>
                    <th>SS</th>
                    <th>SB</th>
                    <th>TM</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $no = 1;
                    $grandH = 0; $grandSS = 0; $grandSB = 0; $grandTM = 0;
                @endphp
                @foreach($grid as $row)
                @php
                    $grandH += $row['totals']['habis'];
                    $grandSS += $row['totals']['sisa_sedikit'];
                    $grandSB += $row['totals']['sisa_banyak'];
                    $grandTM += $row['totals']['tidak_makan'];
                @endphp
                <tr>
                    <td>{{ $no++ }}</td>
                    <td class="nama-col">{{ $row['siswa']->nama_lengkap }}</td>
                    @foreach($row['harian'] as $status)
                        @php
                            $cls = match($status) {
                                'Habis' => 'st-h',
                                'Sisa Sedikit' => 'st-ss',
                                'Sisa Banyak' => 'st-sb',
                                'Tidak Makan' => 'st-tm',
                                default => 'st-none',
                            };
                            $label = match($status) {
                                'Habis' => 'H',
                                'Sisa Sedikit' => 'SS',
                                'Sisa Banyak' => 'SB',
                                'Tidak Makan' => 'TM',
                                default => '-',
                            };
                        @endphp
                        <td class="{{ $cls }}">{{ $label }}</td>
                    @endforeach
                    <td class="st-h">{{ $row['totals']['habis'] }}</td>
                    <td class="st-ss">{{ $row['totals']['sisa_sedikit'] }}</td>
                    <td class="st-sb">{{ $row['totals']['sisa_banyak'] }}</td>
                    <td class="st-tm">{{ $row['totals']['tidak_makan'] }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="2" style="text-align:right;">TOTAL</td>
                    @foreach($tanggalList as $i => $tgl)
                        @php
                            $dayTotal = $grid->sum(fn($r) => $r['harian'][$i] ? 1 : 0);
                        @endphp
                        <td>{{ $dayTotal ?: '' }}</td>
                    @endforeach
                    <td style="color:#1b5e20;">{{ $grandH }}</td>
                    <td style="color:#e65100;">{{ $grandSS }}</td>
                    <td style="color:#b71c1c;">{{ $grandSB }}</td>
                    <td style="color:#424242;">{{ $grandTM }}</td>
                </tr>
            </tbody>
        </table>
        </div>

        @php $grandTotal = $grandH + $grandSS + $grandSB + $grandTM; @endphp
        @if($grandTotal > 0)
        <div class="summary-cards no-print">
            <div class="summary-card" style="background:#e8f5e9;">
                <div class="num" style="color:#2e7d32;">{{ round($grandH/$grandTotal*100, 1) }}%</div>
                <div class="lbl">Habis</div>
            </div>
            <div class="summary-card" style="background:#fff3e0;">
                <div class="num" style="color:#e65100;">{{ round($grandSS/$grandTotal*100, 1) }}%</div>
                <div class="lbl">Sisa Sedikit</div>
            </div>
            <div class="summary-card" style="background:#ffebee;">
                <div class="num" style="color:#c62828;">{{ round($grandSB/$grandTotal*100, 1) }}%</div>
                <div class="lbl">Sisa Banyak</div>
            </div>
            <div class="summary-card" style="background:#f5f5f5;">
                <div class="num" style="color:#666;">{{ round($grandTM/$grandTotal*100, 1) }}%</div>
                <div class="lbl">Tidak Makan</div>
            </div>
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
                <p><strong>Tata Usaha</strong></p>
                <div class="line"></div>
                <p>{{ auth()->user()->name }}</p>
            </div>
        </div>
    </div>
</body>
</html>

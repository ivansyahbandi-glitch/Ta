<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Status Gizi - {{ $kelas->nama_kelas }} - {{ $bulan->translatedFormat('F Y') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { padding: 20px; color: #333; }

        /* Print styles */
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

        /* Kop surat */
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .kop-surat h2 { font-size: 1.3rem; font-weight: 700; text-transform: uppercase; margin-bottom: 2px; }
        .kop-surat h3 { font-size: 1rem; font-weight: 600; margin-bottom: 2px; }
        .kop-surat p { font-size: 0.8rem; color: #555; }

        /* Judul laporan */
        .laporan-title {
            text-align: center;
            margin-bottom: 20px;
        }
        .laporan-title h4 { font-size: 1.1rem; font-weight: 700; text-decoration: underline; margin-bottom: 5px; }
        .laporan-title p { font-size: 0.85rem; color: #555; }

        /* Info */
        .info-box {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.85rem;
        }

        /* Tabel */
        table { width: 100%; border-collapse: collapse; font-size: 0.8rem; margin-bottom: 20px; }
        th, td { border: 1px solid #bbb; padding: 8px 10px; text-align: center; }
        th { background: #f0f4ff; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; }
        td { vertical-align: middle; }
        td.text-left { text-align: left; }
        tr:nth-child(even) { background: #fafbff; }

        /* Badge status */
        .status-baik { background: #e8f5e9; color: #2e7d32; padding: 2px 8px; border-radius: 4px; font-weight: 600; font-size: 0.75rem; }
        .status-kurang { background: #fff3e0; color: #e65100; padding: 2px 8px; border-radius: 4px; font-weight: 600; font-size: 0.75rem; }
        .status-buruk { background: #ffebee; color: #c62828; padding: 2px 8px; border-radius: 4px; font-weight: 600; font-size: 0.75rem; }
        .status-lebih { background: #e3f2fd; color: #1565c0; padding: 2px 8px; border-radius: 4px; font-weight: 600; font-size: 0.75rem; }

        /* TTD */
        .ttd-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            font-size: 0.85rem;
        }
        .ttd-box { text-align: center; width: 200px; }
        .ttd-box .line { border-bottom: 1px solid #333; margin-top: 60px; margin-bottom: 5px; }

        /* Tombol */
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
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
        {{-- Kop Surat --}}
        <div class="kop-surat">
            <h2>SD Negeri 19 Pedada</h2>
            <h3>Sistem Informasi Gizi Siswa (SI-GIZI)</h3>
            <p>Jl. Pancasila, Pedada, Kec. Tlk. Keramat, Kabupaten Sambas, Kalimantan Barat 79465</p>
            <p>Telp. (022) 123-4567 | Email: admin@sdsejahtera.sch.id</p>
        </div>

        {{-- Judul --}}
        <div class="laporan-title">
            <h4>LAPORAN STATUS GIZI SISWA</h4>
            <p>Periode: {{ $bulan->translatedFormat('F Y') }}</p>
        </div>

        {{-- Info --}}
        <div class="info-box">
            <div><strong>Kelas:</strong> {{ $kelas->nama_kelas }}</div>
            <div><strong>Wali Kelas:</strong> {{ $kelas->wali_kelas ?? '-' }}</div>
            <div><strong>Jumlah Siswa:</strong> {{ $data->count() }}</div>
        </div>

        {{-- Tabel Data --}}
        <table>
            <thead>
                <tr>
                    <th style="width:35px;">No</th>
                    <th style="text-align:left;">Nama Siswa</th>
                    <th>L/P</th>
                    <th>Usia</th>
                    <th>TB (cm)</th>
                    <th>BB (kg)</th>
                    <th>IMT</th>
                    <th>Status Gizi</th>
                    <th>Tgl Ukur</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach($data as $item)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td class="text-left">{{ $item['siswa']->nama_lengkap }}</td>
                    <td>{{ $item['siswa']->jenis_kelamin }}</td>
                    <td>{{ $item['siswa']->usia_tahun }}</td>
                    @if($item['pengukuran'])
                        <td>{{ $item['pengukuran']->tinggi_badan }}</td>
                        <td>{{ $item['pengukuran']->berat_badan }}</td>
                        <td>{{ $item['pengukuran']->imt }}</td>
                        <td>
                            @php
                                $cls = match($item['pengukuran']->status_gizi) {
                                    'Gizi Baik' => 'status-baik',
                                    'Gizi Kurang', 'Gizi Kurang Ringan' => 'status-kurang',
                                    'Gizi Buruk' => 'status-buruk',
                                    default => 'status-lebih',
                                };
                            @endphp
                            <span class="{{ $cls }}">{{ $item['pengukuran']->status_gizi }}</span>
                        </td>
                        <td>{{ $item['pengukuran']->tgl_ukur->format('d/m/Y') }}</td>
                    @else
                        <td colspan="5" style="color:#999;font-style:italic;">Belum diukur</td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Ringkasan --}}
        @php
            $measured = $data->filter(fn($d) => $d['pengukuran'] !== null);
            $baik = $measured->filter(fn($d) => $d['pengukuran']->status_gizi === 'Gizi Baik')->count();
            $kurang = $measured->filter(fn($d) => in_array($d['pengukuran']->status_gizi, ['Gizi Kurang', 'Gizi Kurang Ringan']))->count();
            $buruk = $measured->filter(fn($d) => $d['pengukuran']->status_gizi === 'Gizi Buruk')->count();
            $lebih = $measured->filter(fn($d) => in_array($d['pengukuran']->status_gizi, ['Gizi Lebih', 'Obesitas', 'Obesitas Berat']))->count();
        @endphp
        <div style="font-size:0.85rem;margin-bottom:15px;">
            <strong>Ringkasan:</strong>
            Terukur {{ $measured->count() }} dari {{ $data->count() }} siswa —
            <span class="status-baik">Baik: {{ $baik }}</span>
            <span class="status-kurang">Kurang: {{ $kurang }}</span>
            <span class="status-buruk">Buruk: {{ $buruk }}</span>
            <span class="status-lebih">Lebih/Obesitas: {{ $lebih }}</span>
        </div>

        {{-- TTD --}}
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

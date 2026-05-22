<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap Presensi Makan Per Menu - {{ $bulan->translatedFormat('F Y') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { padding: 20px; color: #333; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; font-size: 11px; }
            .page-container { box-shadow: none; border: none; padding: 20px; }
            .menu-section { page-break-inside: avoid; }
        }
        .page-container { max-width: 900px; margin: 0 auto; background: #fff; padding: 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 8px; }
        .kop-surat { text-align: center; border-bottom: 3px double #333; padding-bottom: 15px; margin-bottom: 25px; }
        .kop-surat h2 { font-size: 1.3rem; font-weight: 700; text-transform: uppercase; margin-bottom: 2px; }
        .kop-surat h3 { font-size: 1rem; font-weight: 600; margin-bottom: 2px; }
        .kop-surat p { font-size: 0.8rem; color: #555; }
        .laporan-title { text-align: center; margin-bottom: 20px; }
        .laporan-title h4 { font-size: 1.1rem; font-weight: 700; text-decoration: underline; margin-bottom: 5px; }
        .laporan-title p { font-size: 0.85rem; color: #555; }
        .info-box { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 0.85rem; }
        table { width: 100%; border-collapse: collapse; font-size: 0.8rem; margin-bottom: 10px; }
        th, td { border: 1px solid #bbb; padding: 6px 8px; text-align: center; }
        th { background: #f0f4ff; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; }
        td.text-left { text-align: left; }
        tr:nth-child(even) { background: #fafbff; }
        .total-row { background: #e8eaf6 !important; font-weight: 700; }
        .menu-section { margin-bottom: 28px; }
        .menu-header { background: linear-gradient(135deg, #e8eaf6, #f0f4ff); padding: 12px 16px; border-radius: 8px; margin-bottom: 10px; }
        .menu-header h5 { font-size: 0.95rem; font-weight: 700; color: #1a237e; margin: 0 0 4px; }
        .menu-meta { font-size: 0.8rem; color: #555; display: flex; gap: 16px; flex-wrap: wrap; }
        .summary-badges { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 6px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 4px; font-weight: 600; font-size: 0.75rem; }
        .badge-habis { background: #e8f5e9; color: #2e7d32; }
        .badge-sedikit { background: #fff3e0; color: #e65100; }
        .badge-banyak { background: #ffebee; color: #c62828; }
        .badge-tidak { background: #f5f5f5; color: #666; }
        .ttd-section { display: flex; justify-content: space-between; margin-top: 40px; font-size: 0.85rem; }
        .ttd-box { text-align: center; width: 200px; }
        .ttd-box .line { border-bottom: 1px solid #333; margin-top: 60px; margin-bottom: 5px; }
        .btn-action { display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; border: none; border-radius: 8px; font-size: 0.9rem; font-weight: 600; cursor: pointer; text-decoration: none; color: #fff; }
        .btn-print { background: #1a237e; }
        .btn-back { background: #666; }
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
            <h4>REKAPITULASI PRESENSI MAKAN PER MENU</h4>
            <p>Periode: {{ $bulan->translatedFormat('F Y') }} | Hari Aktif: {{ $hariAktif }} hari</p>
        </div>

        @forelse($rekapPerMenu as $menuIdx => $rm)
        <div class="menu-section">
            <div class="menu-header">
                <h5>🍽️ Menu {{ $menuIdx + 1 }}: {{ $rm['menu'] }}</h5>
                <div class="menu-meta">
                    <span><strong>Disajikan:</strong> {{ $rm['jumlah_hari'] }}x</span>
                    <span><strong>Tanggal:</strong> {{ $rm['tanggal']->join(', ') }}</span>
                </div>
                <div class="summary-badges">
                    <span class="badge badge-habis">Habis: {{ $rm['habis'] }}</span>
                    <span class="badge badge-sedikit">Sisa Sedikit: {{ $rm['sisa_sedikit'] }}</span>
                    <span class="badge badge-banyak">Sisa Banyak: {{ $rm['sisa_banyak'] }}</span>
                    <span class="badge badge-tidak">Tidak Makan: {{ $rm['tidak_makan'] }}</span>
                    @if($rm['total'] > 0)
                        <span class="badge" style="background:#e8eaf6;color:#1a237e;">
                            % Habis: {{ round($rm['habis'] / $rm['total'] * 100, 1) }}%
                        </span>
                    @endif
                </div>
            </div>

            {{-- Tabel per kelas untuk menu ini --}}
            <table>
                <thead>
                    <tr>
                        <th style="width:30px;">No</th>
                        <th style="text-align:left;">Kelas</th>
                        <th>Total</th>
                        <th style="background:#e8f5e9;">Habis</th>
                        <th style="background:#fff3e0;">Sisa Sedikit</th>
                        <th style="background:#ffebee;">Sisa Banyak</th>
                        <th style="background:#f5f5f5;">Tidak Makan</th>
                        <th>% Habis</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rm['per_kelas'] as $ki => $pk)
                    <tr>
                        <td>{{ $ki + 1 }}</td>
                        <td class="text-left">{{ $pk['kelas'] }}</td>
                        <td>{{ $pk['total'] }}</td>
                        <td><strong style="color:#2e7d32;">{{ $pk['habis'] }}</strong></td>
                        <td><strong style="color:#e65100;">{{ $pk['sisa_sedikit'] }}</strong></td>
                        <td><strong style="color:#c62828;">{{ $pk['sisa_banyak'] }}</strong></td>
                        <td><strong style="color:#666;">{{ $pk['tidak_makan'] }}</strong></td>
                        <td><strong>{{ $pk['total'] > 0 ? round($pk['habis'] / $pk['total'] * 100, 1) : 0 }}%</strong></td>
                    </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="2" style="text-align:right;">TOTAL</td>
                        <td>{{ $rm['total'] }}</td>
                        <td style="color:#2e7d32;">{{ $rm['habis'] }}</td>
                        <td style="color:#e65100;">{{ $rm['sisa_sedikit'] }}</td>
                        <td style="color:#c62828;">{{ $rm['sisa_banyak'] }}</td>
                        <td style="color:#666;">{{ $rm['tidak_makan'] }}</td>
                        <td>{{ $rm['total'] > 0 ? round($rm['habis'] / $rm['total'] * 100, 1) : 0 }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @empty
        <div style="text-align:center;padding:40px;color:#999;">
            <p>Belum ada data presensi makan untuk periode ini.</p>
        </div>
        @endforelse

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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Presensi Makan - {{ $kelas->nama_kelas }} - {{ $bulan->translatedFormat('F Y') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { padding: 20px; color: #333; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; font-size: 11px; }
            .page-container { box-shadow: none; border: none; padding: 20px; }
            .day-section { page-break-inside: avoid; }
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
        table { width: 100%; border-collapse: collapse; font-size: 0.8rem; margin-bottom: 15px; }
        th, td { border: 1px solid #bbb; padding: 6px 8px; }
        th { background: #f0f4ff; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; text-align: center; }
        td { text-align: left; }
        td.text-center { text-align: center; }
        tr:nth-child(even) { background: #fafbff; }
        .day-section { margin-bottom: 24px; }
        .day-header { background: linear-gradient(135deg, #e8eaf6, #f0f4ff); padding: 10px 14px; border-radius: 6px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center; }
        .day-header h5 { font-size: 0.9rem; font-weight: 700; color: #1a237e; margin: 0; }
        .day-header .menu-info { font-size: 0.8rem; color: #555; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-weight: 600; font-size: 0.75rem; }
        .badge-habis { background: #e8f5e9; color: #2e7d32; }
        .badge-sedikit { background: #fff3e0; color: #e65100; }
        .badge-banyak { background: #ffebee; color: #c62828; }
        .badge-tidak { background: #f5f5f5; color: #666; }
        .summary-row { background: #e8eaf6 !important; font-weight: 600; }
        .keterangan-cell { font-style: italic; color: #666; font-size: 0.75rem; }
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
            <h4>LAPORAN PRESENSI MAKAN HARIAN</h4>
            <p>Periode: {{ $bulan->translatedFormat('F Y') }}</p>
        </div>

        <div class="info-box">
            <div><strong>Kelas:</strong> {{ $kelas->nama_kelas }}</div>
            <div><strong>Wali Kelas:</strong> {{ $kelas->wali_kelas ?? '-' }}</div>
            <div><strong>Jumlah Siswa:</strong> {{ $siswaList->count() }}</div>
        </div>

        {{-- Detail per hari --}}
        @forelse($detailHarian as $hari)
        <div class="day-section">
            <div class="day-header">
                <h5>📅 {{ $hari['tanggal']->translatedFormat('l, d F Y') }}</h5>
                <div class="menu-info">
                    <strong>Menu:</strong> {{ $hari['menu'] }}
                    @if($hari['alergen'] && $hari['alergen'] !== '-')
                        &nbsp;|&nbsp; <strong>Alergen:</strong> {{ $hari['alergen'] }}
                    @endif
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width:35px;">No</th>
                        <th style="text-align:left;">Nama Siswa</th>
                        <th style="width:120px;">Status Makan</th>
                        <th style="text-align:left;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hari['detail_siswa'] as $i => $ds)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $ds['nama'] }}</td>
                        <td class="text-center">
                            @switch($ds['status_makan'])
                                @case('Habis') <span class="badge badge-habis">Habis</span> @break
                                @case('Sisa Sedikit') <span class="badge badge-sedikit">Sisa Sedikit</span> @break
                                @case('Sisa Banyak') <span class="badge badge-banyak">Sisa Banyak</span> @break
                                @case('Tidak Makan') <span class="badge badge-tidak">Tidak Makan</span> @break
                                @default <span>{{ $ds['status_makan'] }}</span>
                            @endswitch
                        </td>
                        <td class="keterangan-cell">{{ $ds['keterangan'] ?? '-' }}</td>
                    </tr>
                    @endforeach
                    {{-- Ringkasan per hari --}}
                    <tr class="summary-row">
                        <td colspan="2" style="text-align:right;">Ringkasan:</td>
                        <td colspan="2" style="font-size:0.75rem;">
                            <span class="badge badge-habis">Habis: {{ $hari['habis'] }}</span>
                            <span class="badge badge-sedikit">Sisa Sedikit: {{ $hari['sisa_sedikit'] }}</span>
                            <span class="badge badge-banyak">Sisa Banyak: {{ $hari['sisa_banyak'] }}</span>
                            <span class="badge badge-tidak">Tidak Makan: {{ $hari['tidak_makan'] }}</span>
                        </td>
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

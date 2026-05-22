<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\PengukuranFisik;
use App\Models\PresensiMakan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Halaman utama pilih jenis laporan
     */
    public function index()
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        return view('laporan.index', compact('kelasList'));
    }

    /**
     * Laporan Status Gizi per Kelas
     */
    public function statusGizi(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'bulan' => 'required|date_format:Y-m',
        ]);

        $kelas = Kelas::findOrFail($request->kelas_id);
        $bulan = Carbon::createFromFormat('Y-m', $request->bulan);

        // Ambil semua siswa di kelas tersebut
        $siswaList = Siswa::where('kelas_id', $kelas->id)
            ->orderBy('nama_lengkap')
            ->get();

        // Untuk setiap siswa, ambil pengukuran terakhir di bulan tersebut
        $data = $siswaList->map(function ($siswa) use ($bulan) {
            $pengukuran = PengukuranFisik::where('siswa_id', $siswa->id)
                ->whereYear('tgl_ukur', $bulan->year)
                ->whereMonth('tgl_ukur', $bulan->month)
                ->orderBy('tgl_ukur', 'desc')
                ->first();

            return [
                'siswa' => $siswa,
                'pengukuran' => $pengukuran,
            ];
        });

        return view('laporan.status-gizi', compact('kelas', 'bulan', 'data'));
    }

    /**
     * Laporan Rekapitulasi Status Gizi seluruh sekolah
     */
    public function rekapGizi(Request $request)
    {
        $request->validate([
            'bulan' => 'required|date_format:Y-m',
        ]);

        $bulan = Carbon::createFromFormat('Y-m', $request->bulan);

        $kelasList = Kelas::orderBy('nama_kelas')->get();

        $rekap = $kelasList->map(function ($kelas) use ($bulan) {
            $siswaIds = Siswa::where('kelas_id', $kelas->id)->pluck('id');

            // Ambil pengukuran terakhir per siswa di bulan tersebut
            $pengukuran = PengukuranFisik::whereIn('siswa_id', $siswaIds)
                ->whereYear('tgl_ukur', $bulan->year)
                ->whereMonth('tgl_ukur', $bulan->month)
                ->whereIn('id', function ($query) use ($bulan) {
                    $query->selectRaw('MAX(id)')
                        ->from('pengukuran_fisik')
                        ->whereYear('tgl_ukur', $bulan->year)
                        ->whereMonth('tgl_ukur', $bulan->month)
                        ->groupBy('siswa_id');
                })
                ->get();

            return [
                'kelas' => $kelas,
                'total_siswa' => $siswaIds->count(),
                'terukur' => $pengukuran->count(),
                'baik' => $pengukuran->where('status_gizi', 'Gizi Baik')->count(),
                'kurang' => $pengukuran->whereIn('status_gizi', ['Gizi Kurang', 'Gizi Kurang Ringan'])->count(),
                'lebih' => $pengukuran->whereIn('status_gizi', ['Gizi Lebih', 'Obesitas', 'Obesitas Berat'])->count(),
                'buruk' => $pengukuran->where('status_gizi', 'Gizi Buruk')->count(),
            ];
        });

        return view('laporan.rekap-gizi', compact('bulan', 'rekap'));
    }

    /**
     * Laporan Presensi Makan per Kelas — detail per siswa + keterangan
     */
    public function presensiMakan(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'bulan' => 'required|date_format:Y-m',
        ]);

        $kelas = Kelas::findOrFail($request->kelas_id);
        $bulan = Carbon::createFromFormat('Y-m', $request->bulan);

        $siswaList = Siswa::where('kelas_id', $kelas->id)
            ->orderBy('nama_lengkap')
            ->get();

        // Ambil semua presensi di bulan tersebut untuk kelas ini
        $presensi = PresensiMakan::with('siswa')
            ->whereIn('siswa_id', $siswaList->pluck('id'))
            ->whereYear('tanggal', $bulan->year)
            ->whereMonth('tanggal', $bulan->month)
            ->orderBy('tanggal')
            ->get();

        // Detail harian: grouped by tanggal, setiap entry punya data per siswa
        $detailHarian = $presensi->groupBy(fn($p) => $p->tanggal->format('Y-m-d'))
            ->sortKeys()
            ->map(function ($items, $tgl) {
                return [
                    'tanggal' => Carbon::parse($tgl),
                    'menu' => $items->first()->nama_menu ?? '-',
                    'alergen' => $items->first()->alergen ?? '-',
                    'total' => $items->count(),
                    'habis' => $items->where('status_makan', 'Habis')->count(),
                    'sisa_sedikit' => $items->where('status_makan', 'Sisa Sedikit')->count(),
                    'sisa_banyak' => $items->where('status_makan', 'Sisa Banyak')->count(),
                    'tidak_makan' => $items->where('status_makan', 'Tidak Makan')->count(),
                    'detail_siswa' => $items->map(fn($p) => [
                        'nama' => $p->siswa->nama_lengkap ?? '-',
                        'status_makan' => $p->status_makan,
                        'keterangan' => $p->keterangan,
                    ])->values(),
                ];
            })->values();

        return view('laporan.presensi-makan', compact('kelas', 'bulan', 'siswaList', 'detailHarian'));
    }

    /**
     * Laporan Riwayat Presensi Per Siswa (grid harian)
     */
    public function riwayatPresensiSiswa(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'bulan' => 'required|date_format:Y-m',
        ]);

        $kelas = Kelas::findOrFail($request->kelas_id);
        $bulan = Carbon::createFromFormat('Y-m', $request->bulan);
        $jumlahHari = $bulan->daysInMonth;

        // Buat array tanggal dalam bulan
        $tanggalList = [];
        for ($d = 1; $d <= $jumlahHari; $d++) {
            $tanggalList[] = $bulan->copy()->day($d);
        }

        $siswaList = Siswa::where('kelas_id', $kelas->id)
            ->orderBy('nama_lengkap')
            ->get();

        // Ambil semua presensi bulan ini
        $presensi = PresensiMakan::whereIn('siswa_id', $siswaList->pluck('id'))
            ->whereYear('tanggal', $bulan->year)
            ->whereMonth('tanggal', $bulan->month)
            ->get()
            ->groupBy('siswa_id');

        // Susun data grid: siswa x tanggal
        $grid = $siswaList->map(function ($siswa) use ($presensi, $tanggalList) {
            $dataSiswa = $presensi->get($siswa->id, collect());
            $harian = [];
            $totals = ['habis' => 0, 'sisa_sedikit' => 0, 'sisa_banyak' => 0, 'tidak_makan' => 0];

            foreach ($tanggalList as $tgl) {
                $record = $dataSiswa->first(fn($p) => $p->tanggal->format('Y-m-d') === $tgl->format('Y-m-d'));
                $status = $record ? $record->status_makan : null;
                $harian[] = $status;

                if ($status === 'Habis') $totals['habis']++;
                elseif ($status === 'Sisa Sedikit') $totals['sisa_sedikit']++;
                elseif ($status === 'Sisa Banyak') $totals['sisa_banyak']++;
                elseif ($status === 'Tidak Makan') $totals['tidak_makan']++;
            }

            return [
                'siswa' => $siswa,
                'harian' => $harian,
                'totals' => $totals,
            ];
        });

        return view('laporan.riwayat-presensi-siswa', compact('kelas', 'bulan', 'tanggalList', 'grid'));
    }

    /**
     * Rekap Presensi Makan Seluruh Kelas — dikelompokkan per menu
     */
    public function rekapPresensi(Request $request)
    {
        $request->validate([
            'bulan' => 'required|date_format:Y-m',
        ]);

        $bulan = Carbon::createFromFormat('Y-m', $request->bulan);
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        // Ambil semua presensi bulan ini
        $allPresensi = PresensiMakan::with('siswa')
            ->whereYear('tanggal', $bulan->year)
            ->whereMonth('tanggal', $bulan->month)
            ->get();

        // Jumlah hari aktif
        $hariAktif = $allPresensi->pluck('tanggal')->map(fn($t) => $t->format('Y-m-d'))->unique()->count();

        // Group by menu → per kelas breakdown
        $rekapPerMenu = $allPresensi->groupBy(fn($p) => $p->nama_menu ?? 'Tanpa Menu')
            ->sortKeys()
            ->map(function ($items, $namaMenu) use ($kelasList) {
                // Tanggal-tanggal menu ini disajikan
                $tanggalDisajikan = $items->pluck('tanggal')
                    ->map(fn($t) => $t->format('d/m/Y'))
                    ->unique()->sort()->values();

                // Rekap per kelas untuk menu ini
                $perKelas = $kelasList->map(function ($kelas) use ($items) {
                    $siswaIds = Siswa::where('kelas_id', $kelas->id)->pluck('id');
                    $data = $items->whereIn('siswa_id', $siswaIds);

                    if ($data->isEmpty()) return null;

                    return [
                        'kelas' => $kelas->nama_kelas,
                        'total' => $data->count(),
                        'habis' => $data->where('status_makan', 'Habis')->count(),
                        'sisa_sedikit' => $data->where('status_makan', 'Sisa Sedikit')->count(),
                        'sisa_banyak' => $data->where('status_makan', 'Sisa Banyak')->count(),
                        'tidak_makan' => $data->where('status_makan', 'Tidak Makan')->count(),
                    ];
                })->filter()->values();

                return [
                    'menu' => $namaMenu,
                    'tanggal' => $tanggalDisajikan,
                    'jumlah_hari' => $tanggalDisajikan->count(),
                    'total' => $items->count(),
                    'habis' => $items->where('status_makan', 'Habis')->count(),
                    'sisa_sedikit' => $items->where('status_makan', 'Sisa Sedikit')->count(),
                    'sisa_banyak' => $items->where('status_makan', 'Sisa Banyak')->count(),
                    'tidak_makan' => $items->where('status_makan', 'Tidak Makan')->count(),
                    'per_kelas' => $perKelas,
                ];
            })->values();

        return view('laporan.rekap-presensi', compact('bulan', 'rekapPerMenu', 'hariAktif'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\PengukuranFisik;
use App\Models\PresensiMakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function admin()
    {
        $totalSiswa = Siswa::count();
        $totalKelas = Kelas::count();

        // Statistik status gizi dari pengukuran terakhir setiap siswa
        $pengukuranTerakhir = PengukuranFisik::whereIn('id', function ($query) {
            $query->selectRaw('MAX(id)')
                ->from('pengukuran_fisik')
                ->groupBy('siswa_id');
        })->get();

        $giziStats = [
            'baik' => $pengukuranTerakhir->where('status_gizi', 'Gizi Baik')->count(),
            'kurang' => $pengukuranTerakhir->whereIn('status_gizi', ['Gizi Kurang', 'Gizi Kurang Ringan'])->count(),
            'lebih' => $pengukuranTerakhir->whereIn('status_gizi', ['Gizi Lebih', 'Obesitas', 'Obesitas Berat'])->count(),
            'buruk' => $pengukuranTerakhir->where('status_gizi', 'Gizi Buruk')->count(),
        ];

        // Early Warning: siswa dengan BB turun 2 bulan berturut-turut
        $earlyWarnings = $this->getEarlyWarnings();

        // Data grafik tren status gizi per bulan (6 bulan terakhir)
        $trenGizi = $this->getTrenGizi();

        // Presensi makan hari ini
        $presensiHariIni = PresensiMakan::where('tanggal', Carbon::today())->count();

        return view('dashboard.admin', compact(
            'totalSiswa', 'totalKelas', 'giziStats',
            'earlyWarnings', 'trenGizi', 'presensiHariIni'
        ));
    }

    /**
     * Dashboard Guru
     */
    public function guru()
    {
        $kelasList = Kelas::withCount('siswa')->get();

        $presensiHariIni = PresensiMakan::where('tanggal', Carbon::today())
            ->where('recorded_by', auth()->id())
            ->count();

        return view('dashboard.guru', compact('kelasList', 'presensiHariIni'));
    }

    /**
     * Dashboard Orang Tua
     */
    public function ortu()
    {
        $user = auth()->user();
        $siswa = Siswa::with(['kelas', 'riwayatKesehatan'])
            ->find($user->referensi_id);

        if (!$siswa) {
            return view('dashboard.ortu', [
                'siswa' => null,
                'pengukuranTerakhir' => null,
                'dataGrafik' => collect(),
            ]);
        }

        // Load pengukuran terpisah (tanpa limit() dalam eager loading)
        $pengukuranList = PengukuranFisik::where('siswa_id', $siswa->id)
            ->orderBy('tgl_ukur', 'desc')
            ->limit(6)
            ->get();

        // Load presensi terpisah
        $siswa->setRelation('presensiMakan',
            PresensiMakan::where('siswa_id', $siswa->id)
                ->orderBy('tanggal', 'desc')
                ->limit(7)
                ->get()
        );

        $pengukuranTerakhir = $pengukuranList->first();

        // Data grafik pertumbuhan (6 bulan terakhir)
        $dataGrafik = $pengukuranList->sortBy('tgl_ukur')->map(function ($p) {
            return [
                'bulan' => $p->tgl_ukur->format('M Y'),
                'bb' => $p->berat_badan,
                'tb' => $p->tinggi_badan,
                'imt' => $p->imt,
            ];
        })->values();

        return view('dashboard.ortu', compact('siswa', 'pengukuranTerakhir', 'dataGrafik'));
    }

    /**
     * Deteksi Early Warning: BB turun 2 bulan berturut-turut
     * Optimasi: hanya query siswa yang punya ≥3 pengukuran
     */
    private function getEarlyWarnings(): array
    {
        $warnings = [];

        // Hanya ambil siswa yang punya minimal 3 pengukuran ATAU status gizi buruk/kurang
        $siswaIds3Pengukuran = PengukuranFisik::select('siswa_id')
            ->groupBy('siswa_id')
            ->havingRaw('COUNT(*) >= 3')
            ->pluck('siswa_id');

        $siswaIdsBuruk = PengukuranFisik::whereIn('id', function ($query) {
            $query->selectRaw('MAX(id)')
                ->from('pengukuran_fisik')
                ->groupBy('siswa_id');
        })->whereIn('status_gizi', ['Gizi Buruk', 'Gizi Kurang'])
          ->pluck('siswa_id');

        $targetSiswaIds = $siswaIds3Pengukuran->merge($siswaIdsBuruk)->unique();

        if ($targetSiswaIds->isEmpty()) {
            return $warnings;
        }

        $siswaList = Siswa::with('kelas')
            ->whereIn('id', $targetSiswaIds)
            ->get();

        // Load pengukuran per siswa (tanpa limit() dalam eager loading)
        foreach ($siswaList as $siswa) {
            $pengukuran = PengukuranFisik::where('siswa_id', $siswa->id)
                ->orderBy('tgl_ukur', 'desc')
                ->limit(3)
                ->get();

            if ($pengukuran->count() >= 3) {
                $current = $pengukuran[0]->berat_badan;
                $prev1 = $pengukuran[1]->berat_badan;
                $prev2 = $pengukuran[2]->berat_badan;

                // BB turun 2 bulan berturut-turut
                if ($current < $prev1 && $prev1 < $prev2) {
                    $warnings[] = [
                        'siswa' => $siswa,
                        'penurunan' => round($prev2 - $current, 2),
                        'status' => $pengukuran[0]->status_gizi,
                        'bb_terakhir' => $current,
                    ];
                }
            }

            // Status gizi buruk/kurang
            $terakhir = $pengukuran->first();
            if ($terakhir && in_array($terakhir->status_gizi, ['Gizi Buruk', 'Gizi Kurang'])) {
                if (!collect($warnings)->contains(fn($w) => $w['siswa']->id === $siswa->id)) {
                    $warnings[] = [
                        'siswa' => $siswa,
                        'penurunan' => 0,
                        'status' => $terakhir->status_gizi,
                        'bb_terakhir' => $terakhir->berat_badan,
                    ];
                }
            }
        }

        return $warnings;
    }

    /**
     * Data tren status gizi per bulan
     * Fix: 'Gizi Buruk' sekarang punya kategori sendiri (konsisten dengan giziStats)
     */
    private function getTrenGizi(): array
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $pengukuran = PengukuranFisik::whereYear('tgl_ukur', $bulan->year)
                ->whereMonth('tgl_ukur', $bulan->month)->get();

            $data[] = [
                'bulan' => $bulan->format('M Y'),
                'baik' => $pengukuran->where('status_gizi', 'Gizi Baik')->count(),
                'kurang' => $pengukuran->whereIn('status_gizi', ['Gizi Kurang', 'Gizi Kurang Ringan'])->count(),
                'lebih' => $pengukuran->whereIn('status_gizi', ['Gizi Lebih', 'Obesitas', 'Obesitas Berat'])->count(),
                'buruk' => $pengukuran->where('status_gizi', 'Gizi Buruk')->count(),
            ];
        }
        return $data;
    }
}

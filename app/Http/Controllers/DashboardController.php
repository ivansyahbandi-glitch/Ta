<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\PengukuranFisik;
use App\Models\PresensiMakan;
use Illuminate\Http\Request;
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

        $giziStats = $this->getGiziStats();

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
        $totalSiswa = $kelasList->sum('siswa_count');

        $giziStats = $this->getGiziStats();

        $earlyWarnings = $this->getEarlyWarnings();
        $trenGizi = $this->getTrenGizi();

        $presensiHariIni = PresensiMakan::where('tanggal', Carbon::today())
            ->where('recorded_by', auth()->id())
            ->count();

        return view('dashboard.guru', compact(
            'kelasList', 'totalSiswa', 'giziStats',
            'earlyWarnings', 'trenGizi', 'presensiHariIni'
        ));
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
     * Statistik status gizi dari pengukuran terakhir setiap siswa
     */
    private function getGiziStats(): array
    {
        $pengukuranTerakhir = PengukuranFisik::whereIn('id', function ($query) {
            $query->selectRaw('MAX(id)')
                ->from('pengukuran_fisik')
                ->groupBy('siswa_id');
        })->get();

        return [
            'baik' => $pengukuranTerakhir->where('status_gizi', 'Gizi Baik')->count(),
            'kurang' => $pengukuranTerakhir->whereIn('status_gizi', ['Gizi Kurang', 'Gizi Kurang Ringan'])->count(),
            'lebih' => $pengukuranTerakhir->whereIn('status_gizi', ['Gizi Lebih', 'Obesitas', 'Obesitas Berat'])->count(),
            'buruk' => $pengukuranTerakhir->where('status_gizi', 'Gizi Buruk')->count(),
        ];
    }

    /**
     * Deteksi Early Warning: BB turun/naik berturut + status berisiko
     */
    private function getEarlyWarnings(): array
    {
        $warnings = [];

        // Siswa yang punya minimal 3 pengukuran
        $siswaIds3Pengukuran = PengukuranFisik::select('siswa_id')
            ->groupBy('siswa_id')
            ->havingRaw('COUNT(*) >= 3')
            ->pluck('siswa_id');

        // Siswa dengan status gizi berisiko (buruk, kurang, obesitas)
        $siswaIdsBerisiko = PengukuranFisik::whereIn('id', function ($query) {
            $query->selectRaw('MAX(id)')
                ->from('pengukuran_fisik')
                ->groupBy('siswa_id');
        })->whereIn('status_gizi', ['Gizi Buruk', 'Gizi Kurang', 'Obesitas', 'Obesitas Berat'])
          ->pluck('siswa_id');

        $targetSiswaIds = $siswaIds3Pengukuran->merge($siswaIdsBerisiko)->unique();

        if ($targetSiswaIds->isEmpty()) {
            return $warnings;
        }

        $siswaList = Siswa::with('kelas')
            ->whereIn('id', $targetSiswaIds)
            ->get();

        foreach ($siswaList as $siswa) {
            $pengukuran = PengukuranFisik::where('siswa_id', $siswa->id)
                ->orderBy('tgl_ukur', 'desc')
                ->limit(3)
                ->get();

            $added = false;

            if ($pengukuran->count() >= 3) {
                $current = $pengukuran[0]->berat_badan;
                $prev1 = $pengukuran[1]->berat_badan;
                $prev2 = $pengukuran[2]->berat_badan;

                // BB turun 2 bulan berturut-turut (risiko gizi kurang/buruk)
                if ($current < $prev1 && $prev1 < $prev2) {
                    $warnings[] = [
                        'siswa' => $siswa,
                        'tipe' => 'bb_turun',
                        'penurunan' => round($prev2 - $current, 2),
                        'status' => $pengukuran[0]->status_gizi,
                        'bb_terakhir' => $current,
                    ];
                    $added = true;
                }

                // BB naik signifikan 2 bulan berturut-turut (risiko obesitas)
                if (!$added && $current > $prev1 && $prev1 > $prev2) {
                    $kenaikan = $current - $prev2;
                    if ($kenaikan >= 2) { // naik >= 2kg dalam 3 pengukuran
                        $warnings[] = [
                            'siswa' => $siswa,
                            'tipe' => 'bb_naik',
                            'penurunan' => round($kenaikan, 2),
                            'status' => $pengukuran[0]->status_gizi,
                            'bb_terakhir' => $current,
                        ];
                        $added = true;
                    }
                }
            }

            // Status gizi berisiko (buruk, kurang, obesitas)
            $terakhir = $pengukuran->first();
            if (!$added && $terakhir && in_array($terakhir->status_gizi, ['Gizi Buruk', 'Gizi Kurang', 'Obesitas', 'Obesitas Berat'])) {
                $warnings[] = [
                    'siswa' => $siswa,
                    'tipe' => 'status',
                    'penurunan' => 0,
                    'status' => $terakhir->status_gizi,
                    'bb_terakhir' => $terakhir->berat_badan,
                ];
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

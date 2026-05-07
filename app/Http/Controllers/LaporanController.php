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
     * Laporan Presensi Makan per Kelas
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
        $presensi = PresensiMakan::whereIn('siswa_id', $siswaList->pluck('id'))
            ->whereYear('tanggal', $bulan->year)
            ->whereMonth('tanggal', $bulan->month)
            ->orderBy('tanggal')
            ->get();

        // Hitung ringkasan per siswa
        $ringkasan = $siswaList->map(function ($siswa) use ($presensi) {
            $dataSiswa = $presensi->where('siswa_id', $siswa->id);
            return [
                'siswa' => $siswa,
                'total' => $dataSiswa->count(),
                'habis' => $dataSiswa->where('status_makan', 'Habis')->count(),
                'sisa_sedikit' => $dataSiswa->where('status_makan', 'Sisa Sedikit')->count(),
                'sisa_banyak' => $dataSiswa->where('status_makan', 'Sisa Banyak')->count(),
                'tidak_makan' => $dataSiswa->where('status_makan', 'Tidak Makan')->count(),
            ];
        });

        return view('laporan.presensi-makan', compact('kelas', 'bulan', 'ringkasan'));
    }
}

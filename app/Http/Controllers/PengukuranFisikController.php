<?php

namespace App\Http\Controllers;

use App\Models\PengukuranFisik;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\StandarGizi;
use Illuminate\Http\Request;

class PengukuranFisikController extends Controller
{
    /**
     * Tentukan route prefix berdasarkan role user yang login
     */
    private function routePrefix(): string
    {
        return auth()->user()->isAdmin() ? 'admin' : 'guru';
    }

    public function index(Request $request)
    {
        $query = PengukuranFisik::with(['siswa.kelas', 'recorder']);

        // Default: tampilkan pengukuran bulan ini jika tidak ada filter apapun
        $hasFilter = $request->filled('bulan') || $request->filled('kelas_id') || $request->filled('search');
        $bulan = $request->filled('bulan') ? $request->bulan : ($hasFilter ? null : date('Y-m'));

        if ($bulan) {
            $parsed = \Carbon\Carbon::createFromFormat('Y-m', $bulan);
            $query->whereYear('tgl_ukur', $parsed->year)
                  ->whereMonth('tgl_ukur', $parsed->month);
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', fn($q) => $q->where('kelas_id', $request->kelas_id));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', fn($q) => $q->where('nama_lengkap', 'like', "%{$search}%")
                ->orWhere('nisn', 'like', "%{$search}%"));
        }

        $pengukuran = $query->orderBy('tgl_ukur', 'desc')->paginate(20);
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        return view('pengukuran.index', compact('pengukuran', 'kelasList', 'bulan'));
    }

    public function create()
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        return view('pengukuran.create', compact('kelasList'));
    }

    /**
     * Get siswa by kelas (AJAX)
     */
    public function getSiswaByKelas(Request $request)
    {
        $siswa = Siswa::with('riwayatKesehatan')
            ->where('kelas_id', $request->kelas_id)
            ->orderBy('nama_lengkap')
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'nisn' => $s->nisn,
                    'nama_lengkap' => $s->nama_lengkap,
                    'tanggal_lahir' => $s->tanggal_lahir,
                    'jenis_kelamin' => $s->jenis_kelamin,
                    'alergi_makanan' => $s->riwayatKesehatan?->alergi_makanan ?? '',
                ];
            });

        return response()->json($siswa);
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tgl_ukur' => 'required|date|before_or_equal:today',
            'tinggi_badan' => 'required|numeric|min:50|max:200',
            'berat_badan' => 'required|numeric|min:5|max:150',
        ]);

        $siswa = Siswa::findOrFail($request->siswa_id);

        // Hitung IMT
        $imt = PengukuranFisik::hitungIMT($request->berat_badan, $request->tinggi_badan);

        // Tentukan status gizi berdasarkan standar WHO
        $usiaBulan = $siswa->getUsiaInBulan();
        $statusData = StandarGizi::tentukanStatusGizi($imt, $usiaBulan, $siswa->jenis_kelamin);

        PengukuranFisik::create([
            'siswa_id' => $request->siswa_id,
            'tgl_ukur' => $request->tgl_ukur,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'imt' => $imt,
            'status_gizi' => $statusData['status'],
            'z_score' => $statusData['z_score'],
            'recorded_by' => auth()->id(),
        ]);

        $prefix = $this->routePrefix();
        return redirect()->route("{$prefix}.pengukuran.index")->with('success',
            "Pengukuran berhasil disimpan. IMT: {$imt}, Status: {$statusData['status']}");
    }

    public function edit(PengukuranFisik $pengukuran)
    {
        $pengukuran->load('siswa.kelas');
        return view('pengukuran.edit', compact('pengukuran'));
    }

    public function update(Request $request, PengukuranFisik $pengukuran)
    {
        $request->validate([
            'tgl_ukur' => 'required|date|before_or_equal:today',
            'tinggi_badan' => 'required|numeric|min:50|max:200',
            'berat_badan' => 'required|numeric|min:5|max:150',
        ]);

        $siswa = $pengukuran->siswa;

        // Hitung ulang IMT dan status gizi
        $imt = PengukuranFisik::hitungIMT($request->berat_badan, $request->tinggi_badan);
        $usiaBulan = $siswa->getUsiaInBulan();
        $statusData = StandarGizi::tentukanStatusGizi($imt, $usiaBulan, $siswa->jenis_kelamin);

        $pengukuran->update([
            'tgl_ukur' => $request->tgl_ukur,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'imt' => $imt,
            'status_gizi' => $statusData['status'],
            'z_score' => $statusData['z_score'],
        ]);

        $prefix = $this->routePrefix();
        return redirect()->route("{$prefix}.pengukuran.index")->with('success',
            "Pengukuran berhasil diperbarui. IMT: {$imt}, Status: {$statusData['status']}");
    }

    public function destroy(PengukuranFisik $pengukuran)
    {
        $pengukuran->delete();
        $prefix = $this->routePrefix();
        return redirect()->route("{$prefix}.pengukuran.index")->with('success', 'Data pengukuran berhasil dihapus.');
    }
}

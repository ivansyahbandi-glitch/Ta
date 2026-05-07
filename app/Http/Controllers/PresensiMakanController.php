<?php

namespace App\Http\Controllers;

use App\Models\PresensiMakan;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\JadwalMakan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PresensiMakanController extends Controller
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
        $query = PresensiMakan::with(['siswa.kelas', 'recorder']);

        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', fn($q) => $q->where('kelas_id', $request->kelas_id));
        }

        $presensi = $query->orderBy('tanggal', 'desc')->paginate(20);
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        return view('presensi.index', compact('presensi', 'kelasList'));
    }

    public function create()
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $jadwalHariIni = JadwalMakan::with('menu')
            ->where('tanggal', Carbon::today())
            ->first();

        return view('presensi.create', compact('kelasList', 'jadwalHariIni'));
    }

    /**
     * Simpan presensi makan untuk seluruh siswa dalam satu kelas
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date|before_or_equal:today',
            'presensi' => 'required|array',
            'presensi.*.siswa_id' => 'required|exists:siswa,id',
            'presensi.*.status_makan' => 'required|in:Habis,Sisa Sedikit,Sisa Banyak,Tidak Makan',
        ]);

        $jadwal = JadwalMakan::where('tanggal', $request->tanggal)->first();

        foreach ($request->presensi as $data) {
            PresensiMakan::updateOrCreate(
                [
                    'siswa_id' => $data['siswa_id'],
                    'tanggal' => $request->tanggal,
                    'jadwal_id' => $jadwal?->id,
                ],
                [
                    'status_makan' => $data['status_makan'],
                    'keterangan' => $data['keterangan'] ?? null,
                    'recorded_by' => auth()->id(),
                ]
            );
        }

        $prefix = $this->routePrefix();
        return redirect()->route("{$prefix}.presensi.index")->with('success',
            'Presensi makan berhasil disimpan untuk ' . count($request->presensi) . ' siswa.');
    }

    public function edit(PresensiMakan $presensi)
    {
        $presensi->load('siswa.kelas');
        return view('presensi.edit', compact('presensi'));
    }

    public function update(Request $request, PresensiMakan $presensi)
    {
        $request->validate([
            'tanggal' => 'required|date|before_or_equal:today',
            'status_makan' => 'required|in:Habis,Sisa Sedikit,Sisa Banyak,Tidak Makan',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $presensi->update([
            'tanggal' => $request->tanggal,
            'status_makan' => $request->status_makan,
            'keterangan' => $request->keterangan,
        ]);

        $prefix = $this->routePrefix();
        return redirect()->route("{$prefix}.presensi.index")->with('success', 'Presensi berhasil diperbarui.');
    }

    public function destroy(PresensiMakan $presensi)
    {
        $presensi->delete();
        $prefix = $this->routePrefix();
        return redirect()->route("{$prefix}.presensi.index")->with('success', 'Data presensi berhasil dihapus.');
    }
}

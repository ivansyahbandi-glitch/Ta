<?php

namespace App\Http\Controllers;

use App\Models\PresensiMakan;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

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

        // Default: tampilkan presensi hari ini jika tidak ada filter apapun
        $hasFilter = $request->filled('tanggal') || $request->filled('kelas_id') || $request->filled('search');
        $tanggal = $request->filled('tanggal') ? $request->tanggal : ($hasFilter ? null : date('Y-m-d'));

        if ($tanggal) {
            $query->where('tanggal', $tanggal);
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', fn($q) => $q->where('kelas_id', $request->kelas_id));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', fn($q) => $q->where('nama_lengkap', 'like', "%{$search}%")
                ->orWhere('nisn', 'like', "%{$search}%"));
        }

        $presensi = $query->orderBy('tanggal', 'desc')->paginate(50);
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        return view('presensi.index', compact('presensi', 'kelasList', 'tanggal'));
    }

    public function create()
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        return view('presensi.create', compact('kelasList'));
    }

    /**
     * Simpan presensi makan untuk seluruh siswa dalam satu kelas.
     * Nama menu dan alergen langsung diinput saat presensi.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date|before_or_equal:today',
            'nama_menu' => 'required|string|max:100',
            'alergen' => 'nullable|string|max:255',
            'presensi' => 'required|array',
            'presensi.*.siswa_id' => 'required|exists:siswa,id',
            'presensi.*.status_makan' => 'required|in:Habis,Sisa Sedikit,Sisa Banyak,Tidak Makan',
        ]);

        foreach ($request->presensi as $data) {
            PresensiMakan::updateOrCreate(
                [
                    'siswa_id' => $data['siswa_id'],
                    'tanggal' => $request->tanggal,
                ],
                [
                    'nama_menu' => $request->nama_menu,
                    'alergen' => $request->alergen,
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

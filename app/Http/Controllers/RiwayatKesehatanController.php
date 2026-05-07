<?php

namespace App\Http\Controllers;

use App\Models\RiwayatKesehatan;
use App\Models\Siswa;
use Illuminate\Http\Request;

class RiwayatKesehatanController extends Controller
{
    public function create(Siswa $siswa)
    {
        $riwayat = $siswa->riwayatKesehatan;
        return view('riwayat-kesehatan.form', compact('siswa', 'riwayat'));
    }

    public function store(Request $request, Siswa $siswa)
    {
        $request->validate([
            'alergi_makanan' => 'nullable|string|max:500',
            'riwayat_penyakit' => 'nullable|string|max:500',
            'catatan_khusus' => 'nullable|string|max:500',
        ]);

        RiwayatKesehatan::updateOrCreate(
            ['siswa_id' => $siswa->id],
            $request->only('alergi_makanan', 'riwayat_penyakit', 'catatan_khusus')
        );

        return redirect()->route('admin.siswa.show', $siswa)
            ->with('success', 'Riwayat kesehatan berhasil disimpan.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\JadwalMakan;
use App\Models\KatalogMenu;
use Illuminate\Http\Request;

class JadwalMakanController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalMakan::with('menu');

        if ($request->filled('minggu')) {
            $start = \Carbon\Carbon::parse($request->minggu)->startOfWeek();
            $end = $start->copy()->endOfWeek();
            $query->whereBetween('tanggal', [$start, $end]);
        } else {
            $start = now()->startOfWeek();
            $end = now()->endOfWeek();
            $query->whereBetween('tanggal', [$start, $end]);
        }

        $jadwal = $query->orderBy('tanggal')->orderBy('waktu_makan')->get();
        return view('jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        $menuList = KatalogMenu::orderBy('nama_menu')->get();
        return view('jadwal.create', compact('menuList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:katalog_menu,id',
            'tanggal' => 'required|date',
            'waktu_makan' => 'required|in:pagi,siang',
        ]);

        JadwalMakan::updateOrCreate(
            ['tanggal' => $request->tanggal, 'waktu_makan' => $request->waktu_makan],
            ['menu_id' => $request->menu_id]
        );

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal makan berhasil disimpan.');
    }

    public function destroy(JadwalMakan $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}

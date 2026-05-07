<?php

namespace App\Http\Controllers;

use App\Models\KatalogMenu;
use Illuminate\Http\Request;

class KatalogMenuController extends Controller
{
    public function index()
    {
        $menus = KatalogMenu::orderBy('nama_menu')->get();
        return view('menu.index', compact('menus'));
    }

    public function create()
    {
        return view('menu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'komposisi' => 'nullable|string',
            'kalori' => 'nullable|numeric|min:0',
            'alergen' => 'nullable|string',
        ]);

        KatalogMenu::create($request->only('nama_menu', 'deskripsi', 'komposisi', 'kalori', 'alergen'));

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(KatalogMenu $menu)
    {
        return view('menu.edit', compact('menu'));
    }

    public function update(Request $request, KatalogMenu $menu)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'komposisi' => 'nullable|string',
            'kalori' => 'nullable|numeric|min:0',
            'alergen' => 'nullable|string',
        ]);

        $menu->update($request->only('nama_menu', 'deskripsi', 'komposisi', 'kalori', 'alergen'));

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diupdate.');
    }

    public function destroy(KatalogMenu $menu)
    {
        if ($menu->jadwalMakan()->exists()) {
            return redirect()->route('admin.menu.index')
                ->with('error', 'Menu tidak bisa dihapus karena masih terhubung dengan jadwal makan.');
        }

        $menu->delete();
        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus.');
    }
}

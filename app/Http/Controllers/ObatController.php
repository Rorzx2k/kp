<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
use App\Models\Stok;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::with('stoks')->latest()->get();
        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $nama_obat = $request->nama_obat;
        $harga = str_replace('.', '', $request->harga_jual);
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        Obat::create([
            'nama_obat' => $nama_obat,
            'harga_jual' => $harga,
        ]);

        return redirect()->route('obat.index')->with('success', 'Data Obat Berhasil ditambahkan');
    }

    public function edit($id)
    {
        $obat = Obat::findOrFail($id);
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, $id)
    {

        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update($validated);

        
        return redirect()->route('obat.index')->with('success', 'Data Obat Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Data Obat Berhasil Dihapus');
    }
}

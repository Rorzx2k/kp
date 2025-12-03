<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
use App\Models\Stok;

class StokController extends Controller
{
    public function index($obat_id)
    {
        $obat = Obat::with('stoks')->findOrFail($obat_id);
        return view('stok.index', compact('obat'));
    }

    public function create($obat_id)
    {
        $obat = Obat::findOrFail($obat_id);
        $satuans = ['strip', 'botol', 'tube', 'box', 'sachet'];
        return view('stok.create', compact('obat', 'satuans'));
    }

    public function store(Request $request, $obat_id)
    {
        $validate = $request->validate([
            'kode_batch' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|in:strip,botol,tube,box,sachet',
            'tanggal_masuk' => 'required|date',
            'tanggal_kadaluwarsa' => 'required|date|after_or_equal:tanggal_masuk',
        ]);

        $obat = Obat::findOrFail($obat_id);

        Stok::create([
            'obat_id' => $obat->id,
            'kode_batch' => $validate['kode_batch'],
            'jumlah' => $validate['jumlah'],
            'satuan' => $validate['satuan'],
            'tanggal_masuk' => $validate['tanggal_masuk'],
            'tanggal_kadaluwarsa' => $validate['tanggal_kadaluwarsa'],
        ]);

        return redirect()->route('stok.index', $obat->id)->with('Berhasil', 'Stok Berhasil Ditambahkan' . $obat->nama_obat);
    }

    public function destroy($id)
    {
        $stok = Stok::findOrFail($id);
        $obat_id = $stok->obat_id;
        $stok->delete();

        return redirect()->route('stok.index', $obat_id)->with('Berhasil', 'Batch Stok Berhasil Dihapus.');
    }
}

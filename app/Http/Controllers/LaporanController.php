<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');

        $query = Transaksi::with(['user', 'obat', 'transaksiDetails.obat'])
            ->when($tanggalMulai && $tanggalSelesai, function ($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->whereBetween('tanggal_transaksi', [$tanggalMulai, $tanggalSelesai]);
            })
            ->orderBy('tanggal_transaksi', 'desc');

        $transaksis = $query->get();

        return view('laporan.index', compact('transaksis', 'tanggalMulai', 'tanggalSelesai'));
    }

    // Jika ingin fitur cetak (opsional)
    public function print(Request $request)
{
    $tanggalMulai = $request->tanggal_mulai;
    $tanggalSelesai = $request->tanggal_selesai;

    $query = Transaksi::with(['user', 'obat', 'stok', 'transaksiDetails.obat']);

    if ($tanggalMulai) {
        $query->whereDate('tanggal_transaksi', '>=', $tanggalMulai);
    }
    if ($tanggalSelesai) {
        $query->whereDate('tanggal_transaksi', '<=', $tanggalSelesai);
    }

    $transaksis = $query->orderBy('tanggal_transaksi', 'desc')->get();

    return view('laporan.print', compact('transaksis', 'tanggalMulai', 'tanggalSelesai'));
}
}

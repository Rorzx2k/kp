<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
use Illuminate\Support\Carbon;
use App\Models\Stok;

class LaporanObatController extends Controller
{
    public function index(Request $request)
    {
        // Ambil tanggal hari ini dan 6 bulan ke depan
        $today = Carbon::now();
        $sixMonthsLater = Carbon::now()->addMonths(6);

        // Ambil stok yang akan kadaluwarsa dalam 6 bulan ke depan
        $stokHampirKadaluwarsa = Stok::with('obat')
            ->whereBetween('tanggal_kadaluwarsa', [$today, $sixMonthsLater])
            ->orderBy('tanggal_kadaluwarsa', 'asc')
            ->get();

        return view('laporan.obat_kadaluwarsa', compact('stokHampirKadaluwarsa', 'today', 'sixMonthsLater'));
    }

    public function printLaporanObat()
{
    $today = \Carbon\Carbon::now();
    $sixMonthsLater = \Carbon\Carbon::now()->addMonths(6);

    $stokHampirKadaluwarsa = Stok::with('obat')
        ->whereBetween('tanggal_kadaluwarsa', [$today, $sixMonthsLater])
        ->orderBy('tanggal_kadaluwarsa', 'asc')
        ->get();

    return view('laporan.print-obat', compact(
        'stokHampirKadaluwarsa',
        'today',
        'sixMonthsLater'
    ));
}
}

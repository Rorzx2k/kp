<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Obat;
use App\Models\Stok;
use Carbon\Carbon;
use App\Models\Transaksi;
use App\Models\User;

use function Symfony\Component\Clock\now;

class DashboardController extends Controller
{
    public function index()
    {
        $totalObat = Obat::count();
        $today = Carbon::now();
        $sixMonthsLater = Carbon::now()->addMonths(6);

        $stokHampirKadaluwarsa = Stok::with('obat')
            ->whereBetween('tanggal_kadaluwarsa', [$today, $sixMonthsLater])
            ->orderBy('tanggal_kadaluwarsa', 'asc')
            ->count();
        $users = Auth::user();

        $recentTransaksi = Transaksi::with(['obat', 'user'])
            ->orderBy('tanggal_transaksi', 'desc')
            ->limit(8)
            ->get();

            $data = [
            'users' => $users,
            'totalObat' => $totalObat,
            'stokHampirKadaluwarsa' => $stokHampirKadaluwarsa,
            'sixMonthsLater' => $sixMonthsLater,
            'recentTransaksi' => $recentTransaksi,
        ];

        if (!$users->role ?? ''){
            return redirect()->route('login');
        }

        switch ($users->role)
        {
            case 'apoteker':
                return view('apoteker.dashboard',$data);
            case 'pegawai':
                return view('pegawai.dashboard', $data);
            case 'admin':
                return view('admin.dashboard', $data);

            default:
                abort(403, 'Role tidak dikenali');
        }
    }
}

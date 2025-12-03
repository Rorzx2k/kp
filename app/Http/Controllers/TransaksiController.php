<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Obat;
use App\Models\User;
use App\Models\Stok;
use Exception;
use Illuminate\Support\Facasdes\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Services\CartService;

class TransaksiController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search');
        $obats = Obat::with('stoks')->when($search, function ($q, $search) {
                return $q->where('nama_obat', 'like', "%{$search}%");
            })
            ->orderBy('nama_obat', 'asc')
            ->paginate(12);

        foreach($obats as $obat){
            $obat->total_stok = $obat->stoks->sum('jumlah');
        }

        $cart = session()->get('cart', []);

        return view('transaksi.index', compact('obats', 'cart', 'search'));
    }

    public function addToCart($id)
    {
        $obat = Obat::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['jumlah']++;
        } else {
            $cart[$id] = [
                'nama_obat' => $obat->nama_obat,
                'harga_jual' => $obat->harga_jual,
                'jumlah' => 1,
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success', 'Obat ditambahkan ke keranjang!');
    }

    public function updateCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['jumlah'] = max(1, $request->jumlah);
            session()->put('cart', $cart);
        }
        return back();
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return back();
    }

    public function store(Request $request)
    {
            $cart = session()->get('cart', []);

    if (empty($cart)) {
        return back()->with('error', 'Keranjang kosong!');
    }

    DB::beginTransaction();

    try {
        // 🔍 1. Cek stok untuk setiap item di keranjang sebelum buat transaksi
        foreach ($cart as $id => $item) {
            $jumlahDibutuhkan = $item['jumlah'];

            // Ambil semua stok batch yang masih tersedia
            $stokList = Stok::where('obat_id', $id)
                ->where('jumlah', '>', 0)
                ->orderBy('tanggal_kadaluwarsa', 'asc')
                ->get();

            $totalStok = $stokList->sum('jumlah');

            // ❌ Jika stok tidak cukup
            if ($totalStok < $jumlahDibutuhkan) {
                DB::rollBack();
                return back()->with('error', "Stok untuk obat '{$item['nama_obat']}' tidak mencukupi! Tersedia hanya {$totalStok}.");
            }
        }

        // 💰 2. Hitung total harga semua item
        $total = collect($cart)->sum(fn($item) => $item['harga_jual'] * $item['jumlah']);

        $firstObatId = array_key_first($cart);
        $firstStok = Stok::where('obat_id', $firstObatId)
            ->where('jumlah', '>', 0)
            ->orderBy('tanggal_kadaluwarsa', 'asc')
            ->first();

        // 🧾 3. Simpan transaksi utama
        $transaksi = Transaksi::create([
            'kode_transaksi' => 'TRX-' . time(),
            'tanggal_transaksi' => now(),
            'total_harga' => $total,
            'metode_pembayaran' => $request->metode_pembayaran,
            'user_id' => auth()->id(),
        ]);

        

        // 💊 4. Proses pengurangan stok per obat (FIFO)
        foreach ($cart as $id => $item) {
            $jumlah = $item['jumlah'];

            $stokList = Stok::where('obat_id', $id)
                ->where('jumlah', '>', 0)
                ->orderBy('tanggal_kadaluwarsa', 'asc')
                ->get();

            foreach ($stokList as $stok) {
                if ($jumlah <= 0) break;

                if ($stok->jumlah >= $jumlah) {
                    $stok->jumlah -= $jumlah;
                    $stok->save();
                    $jumlah = 0;
                } else {
                    $jumlah -= $stok->jumlah;
                    $stok->jumlah = 0;
                    $stok->save();
                }
            }

            // 🧾 Simpan detail transaksi
            TransaksiDetail::create([
                'transaksi_id' => $transaksi->id,
                'obat_id' => $id,
                'jumlah' => $item['jumlah'],
                'harga_satuan' => $item['harga_jual'],
                'subtotal' => $item['harga_jual'] * $item['jumlah'],
            ]);
        }

        DB::commit();
        session()->forget('cart');

        return redirect()->route('transaksi.print', $transaksi->id);
        // return back()->with('success', 'Transaksi berhasil disimpan!');
         } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }

        // return redirect()->route('transaksi.print', $transaksi->id);
    }

    public function print($id)
    {
    $trx = Transaksi::with(['user','stok','obat','transaksiDetails'])->findOrFail($id);

    $print = $trx->get();

    return view('transaksi.print', compact('trx','print'));
    }

}

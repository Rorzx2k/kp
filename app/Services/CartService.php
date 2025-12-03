<?php 

namespace App\Services;

use Illuminate\Support\Facades\Session;
use App\Models\Obat;
use App\Models\Stok;

class CartService
{
    protected $key = 'cart';

    public function all()
    {
        return session::get($this->key, []);
    }

    public function add($stok_id, $qty = 1)
    {
        $cart = $this->all();
        $stok = Stok::with('obats')->findOrFail($stok_id);

        if($stok->jumlah < $qty){
            return false;
        }
        if(isset($cart[$stok_id])){
            $cart[$stok_id]['qty'] += $qty;
        }else{
            $cart[$stok_id] = [
                'stok_id' => $stok_id,
                'obat_id' => $stok->obat_id,
                'nama_obat' => $stok->obats->nama_obat,
                'kode_batch' => $stok->kode_batch,
                'harga_satuan' => $stok->obat->harga_jual,
                'qty' => $qty,
                'subtotal' => $stok->obat->harga_jual * $qty,
            ];
        }
        session::put($this->key, $cart);
        return true;
    }

     public function update($stok_id, $qty)
    {
        $cart = $this->all();
        if (isset($cart[$stok_id])) {
            $stok = Stok::find($stok_id);
            if ($stok && $stok->jumlah >= $qty) {
                $cart[$stok_id]['qty'] = $qty;
                $cart[$stok_id]['subtotal'] = $cart[$stok_id]['harga'] * $qty;
                Session::put($this->key, $cart);
            }
        }
    }

    public function remove($stok_id)
    {
        $cart = $this->all();
        unset($cart[$stok_id]);
        Session::put($this->key, $cart);
    }


     public function clear()
    {
        Session::forget($this->key);
    }

    public function total()
    {
        return collect($this->all())->sum('subtotal');
    }

    public function total()
    {
        return collect($this->all())->sum('subtotal');
    }
}
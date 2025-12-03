<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'tanggal_transaksi',
        'total_harga',
        'metode_pembayaran',
        'user_id',
        'obat_id',
        'stok_id',
    ];

    public function detail()
    {
        return $this->belongsTo(TransaksiDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transaksiDetails()
    {
        return $this->HasMany(TransaksiDetail::class, 'transaksi_id');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }

    public function stok()
    {
        return $this->belongsTo(Stok::class);
    }
}

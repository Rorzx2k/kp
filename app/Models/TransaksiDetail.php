<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiDetail extends Model
{
    protected $table = 'transaksidetails';

    protected $fillable = [
        'transaksi_id',
        'obat_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function stok()
    {
        return $this->belongsTo(Stok::class);
    }
}

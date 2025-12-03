<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    protected $fillable = ['nama_obat','harga_jual'];

    public function stoks()
    {
        return $this->hasMany(Stok::class);
    }

    public function getTotalStokAttribute()
    {
        return $this->stoks->sum('jumlah');
    }

    public function transaksiDetails()
    {
        return $this->hasMany(TransaksiDetail::class);
    }
}

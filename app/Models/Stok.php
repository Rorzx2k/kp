<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    use HasFactory;

    protected $fillable = [
        'obat_id',
        'kode_batch',
        'satuan',
        'jumlah',
        'tanggal_masuk',
        'tanggal_kadaluwarsa',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}

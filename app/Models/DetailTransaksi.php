<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksis';

    protected $guarded = [];

    // Relasi: detail milik satu transaksi
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    // Relasi: detail milik satu obat
    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}

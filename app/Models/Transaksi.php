<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';

    protected $guarded = [];

    protected $dates = ['tanggal'];

    // Relasi nama obat
    public function obat()
    {
        return $this->belongsTo(\App\Models\Obat::class, 'id');
    }

    // Relasi: 1 transaksi punya banyak detail
    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }

    // Relasi tidak langsung ke obat (melalui detail)
    public function obats()
    {
        return $this->belongsToMany(
            Obat::class,
            'detail_transaksis',
            'transaksi_id',
            'obat_id'
        )->withPivot('jumlah', 'harga', 'subtotal', 'laba');
    }
}

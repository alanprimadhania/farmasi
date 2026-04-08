<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obats';

    protected $guarded = [];

    protected $dates = ['tanggal_kadaluarsa'];

    // Relasi: Obat milik satu jenis
    public function jenis()
    {
        return $this->belongsTo(JenisObat::class, 'jenis_id');
    }

    // Relasi: Obat punya banyak detail transaksi
    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class, 'obat_id');
    }

    // Helper: cek apakah sudah expired
    public function isExpired()
    {
        return $this->tanggal_kadaluarsa < now();
    }

    // Helper: hampir expired (30 hari)
    public function isNearExpired()
    {
        return $this->tanggal_kadaluarsa <= now()->addDays(30)
            && $this->tanggal_kadaluarsa >= now();
    }
}
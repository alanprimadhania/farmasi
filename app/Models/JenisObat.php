<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisObat extends Model
{
    use HasFactory;

    protected $table = 'jenis_obats';

    protected $guarded = [];

    // Relasi: 1 jenis punya banyak obat
    public function obats()
    {
        return $this->hasMany(Obat::class, 'jenis_id');
    }
}

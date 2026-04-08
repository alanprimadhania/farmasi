<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Obat;

class DashboardController extends Controller
{
    public function index()
    {
        $totalHariIni = Transaksi::whereDate('tanggal', today())->sum('total');
        $totalBulanIni = Transaksi::whereMonth('tanggal', now()->month)->sum('total');
        $totalLaba = Transaksi::sum('laba');

        $jumlahObat = Obat::count();
        $stokMenipis = Obat::where('stok','<=',10)->count();

        $expired = Obat::where('tanggal_kadaluarsa', '<', now())->count();
        $hampirExpired = Obat::whereBetween('tanggal_kadaluarsa', [now(), now()->addDays(30)])->count();

        return view('dashboard', compact(
            'totalHariIni',
            'totalBulanIni',
            'totalLaba',
            'jumlahObat',
            'expired',
            'hampirExpired',
            'stokMenipis'
        ));
    }
}

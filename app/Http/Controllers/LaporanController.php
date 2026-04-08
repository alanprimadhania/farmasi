<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Exports\LaporanHarianExport;
use App\Exports\LaporanBulananExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function harian(Request $request)
    {
    $tanggal = $request->tanggal ?? date('Y-m-d');

    $data = Transaksi::with('obat')
        ->whereDate('tanggal', $tanggal)
        ->get();

    return view('laporan.harian', compact('data'));
    }

public function bulanan(Request $request)
{
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    $data = Transaksi::with(['detailTransaksis.obat'])
        ->whereMonth('created_at', $bulan)
        ->whereYear('created_at', $tahun)
        ->get();

    return view('laporan.bulanan', compact('data'));
}

    public function labaRugi()
    {
        $totalPendapatan = Transaksi::sum('total');
        $totalLaba = Transaksi::sum('laba');

        return view('laporan.laba-rugi', compact('totalPendapatan', 'totalLaba'));
    }

    public function produk() 
    {
        return view('laporan.produk');
    }

    // EXCEL
    public function exportExcel(Request $request)
    {
        $tanggal = $request->tanggal ?? date('Y-m-d');

        return Excel::download(
            new LaporanHarianExport($tanggal),
            'laporan-harian-'.$tanggal.'.xlsx'
        );
    }

    public function laporanHarian(Request $request)
    {
        $tanggal = $request->tanggal ?? date('Y-m-d');

        $data = Transaksi::with('detailTransaksis.obat')
                ->whereDate('created_at', $tanggal)
                ->get();

        return view('laporan.harian', compact('data','tanggal'));
    }
public function exportBulananExcel(Request $request)
{
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    return Excel::download(
        new LaporanBulananExport($bulan, $tahun),
        'laporan-bulanan-'.$bulan.'-'.$tahun.'.xlsx'
    );
}
}

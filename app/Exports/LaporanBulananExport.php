<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanBulananExport implements FromCollection, WithHeadings
{
    protected $bulan;
    protected $tahun;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function collection()
    {
        $transaksi = Transaksi::with('detailTransaksis.obat')
            ->whereMonth('created_at', $this->bulan)
            ->whereYear('created_at', $this->tahun)
            ->get();

        $data = [];
        $no = 1;
        $totalPenjualan = 0;
        $totalLaba = 0;

        foreach ($transaksi as $trx) {
            $namaObat = '';
            foreach ($trx->detailTransaksis as $detail) {
                $namaObat .= ($detail->obat->nama_obat ?? '-') . ', ';
            }

            $data[] = [
                'no' => $no++,
                'tanggal' => date('d-m-Y', strtotime($trx->created_at)),
                'nama_obat' => rtrim($namaObat, ', '),
                'total' => $trx->total,
                'laba' => $trx->laba
            ];

            $totalPenjualan += $trx->total;
            $totalLaba += $trx->laba;
        }

        // Tambahkan baris ringkasan
        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', 'Total Penjualan', $totalPenjualan, ''];
        $data[] = ['', '', 'Total Laba', '', $totalLaba];

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Nama Obat',
            'Total Penjualan',
            'Laba'
        ];
    }
}
<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanHarianExport implements FromCollection, WithHeadings
{
    protected $tanggal;

    public function __construct($tanggal)
    {
        $this->tanggal = $tanggal;
    }

    public function collection()
    {
        $transaksi = Transaksi::with('detailTransaksis.obat')
            ->whereDate('created_at', $this->tanggal)
            ->get();

        $data = [];
        $no = 1;
        $totalPenjualan = 0;
        $totalLaba = 0;

        foreach ($transaksi as $trx) {

            foreach ($trx->detailTransaksis as $detail) {

                $data[] = [
                    'no' => $no++,
                    'nama_obat' => $detail->obat->nama_obat ?? '-',
                    'jumlah' => $detail->jumlah,
                    'total' => $trx->total,
                    'laba' => $trx->laba
                ];
            }

            $totalPenjualan += $trx->total;
            $totalLaba += $trx->laba;
        }

        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', 'Total Penjualan', $totalPenjualan, ''];
        $data[] = ['', '', 'Total Laba', $totalLaba, ''];

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Obat',
            'Jumlah',
            'Total',
            'Laba'
        ];
    }
}
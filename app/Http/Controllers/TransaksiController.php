<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Obat;
use Barryvdh\DomPDF\Facade\Pdf;



class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $query = Transaksi::with('detailTransaksis.obat');

  if($request->filter == 'tanggal' && $request->tanggal){
        $query->whereDate('created_at', $request->tanggal);
    }

     $data = $query->latest()->paginate(10)->withQueryString();

    return view('transaksi.index', compact('data'));
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $obat = Obat::all();
        return view('transaksi.create', compact('obat'));
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    // Validasi: pastikan data_transaksi tidak kosong
    $items = json_decode($request->data_transaksi, true);

    if (empty($items)) {
        return back()->with('error', 'Keranjang masih kosong!')->withInput();
    }

    // Bersihkan format Rupiah dari input bayar → ambil angka saja
    $bayar = (int) preg_replace('/[^0-9]/', '', $request->bayar);

    $total = 0;
    $laba  = 0;

    $transaksi = Transaksi::create([
        'tanggal' => now(),
        'total'   => 0,
        'laba'    => 0,
        'bayar'   => $bayar,  // ← simpan sebagai integer, bukan string "Rp 1.000"
    ]);

    foreach ($items as $item) {
        $obat = Obat::find($item['obat_id']);

        if (!$obat) continue; // Amankan jika obat tidak ditemukan

        $subtotal  = $item['subtotal'];
        $laba_item = ($obat->harga_jual - $obat->harga_beli) * $item['jumlah'];

        DetailTransaksi::create([
            'transaksi_id' => $transaksi->id,
            'obat_id'      => $obat->id,
            'jumlah'       => $item['jumlah'],
            'harga'        => $item['harga'],
            'subtotal'     => $subtotal,
            'laba'         => $laba_item,
        ]);

        $obat->stok -= $item['jumlah'];
        $obat->save();

        $total += $subtotal;
        $laba  += $laba_item;
    }

    $transaksi->update([
        'total' => $total,
        'laba'  => $laba,
    ]);

    return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Transaksi::with('detailTransaksis.obat')
            ->findOrFail($id);

        return view('transaksi.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    // CETAK PDF
    public function cetakPdf($id)
    {
        $data = Transaksi::with('detailTransaksis.obat')->findOrFail($id);
    
        $pdf = Pdf::loadView('transaksi.pdf', [
            'data' => $data
        ]);
    
        return $pdf->stream('transaksi-'.$id.'.pdf');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Transaksi::destroy($id);
        return back()->with('success', 'Transaksi dihapus');
    }
}

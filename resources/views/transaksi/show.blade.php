@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black">Detail Transaksi</h3>

<a href="{{ route('transaksi.cetak', $data->id) }}" 
   class="btn btn-danger" 
   target="_blank">
   Cetak PDF
</a>

    <hr>

    @foreach($data->detailTransaksis as $detail)
        <p><strong>Nama Obat:</strong> {{ $detail->obat->nama_obat }}</p>
        <p><strong>Jumlah:</strong> {{ $detail->jumlah }}</p>
        <p><strong>Harga Satuan:</strong> Rp {{ number_format($detail->harga) }}</p>
        <p><strong>Subtotal:</strong> Rp {{ number_format($detail->subtotal) }}</p>
        {{-- <p><strong>Laba:</strong> Rp {{ number_format($detail->laba) }}</p> --}}
        <hr>
    @endforeach

    
    <p><strong>Total Transaksi:</strong> Rp {{ number_format($data->total) }}</p>
    {{-- <p><strong>Total Laba:</strong> Rp {{ number_format($data->laba) }}</p> --}}

    <hr>

    
<p><strong>Uang Bayar:</strong> 
    Rp {{ number_format($data->bayar ?? 0) }}
</p>

<p><strong>Uang Kembali:</strong> 
    Rp {{ number_format(($data->bayar ?? 0) - $data->total) }}
</p>

</div>

@endsection
@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black">Laporan Harian</h3>

<div class="mb-3">
    <a href="{{ route('laporan.excel', ['tanggal' => request('tanggal')]) }}"
       class="btn btn-success">
       Export Excel
    </a>
</div>

<form method="GET" class="row mb-3">
    <div class="col-md-4">
        <input type="date" name="tanggal" class="form-control" 
               value="{{ request('tanggal') ?? date('Y-m-d') }}">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary">Tampilkan</button>
    </div>
</form>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Obat</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Laba</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $key => $trx)
        <tr>
            <td>{{ $key+1 }}</td>
             <td>
              @foreach($trx->detailTransaksis as $detail)
                {{ $detail->obat->nama_obat ?? 'Obat tidak ditemukan' }} <br>
               @endforeach
            </td>
            <td>
             @foreach($trx->detailTransaksis as $detail)
              {{ $detail->jumlah }} <br>
             @endforeach
            </td>
            <td>Rp {{ number_format($trx->total) }}</td>
            <td>Rp {{ number_format($trx->laba) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Tidak ada transaksi</td>
        </tr>
        @endforelse
    </tbody>
</table>

@if(count($data) > 0)
<div class="mt-3">
    <div class="alert alert-info">
        <strong>Total Penjualan:</strong> 
        Rp {{ number_format($data->sum('total')) }}
        <br>
        <strong>Total Laba:</strong> 
        Rp {{ number_format($data->sum('laba')) }}
    </div>
</div>
@endif

@endsection

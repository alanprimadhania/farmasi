@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black">Data Transaksi</h3>

<a href="{{ route('transaksi.create') }}" 
   class="btn btn-primary mb-3" style="background-color: #eb84a3;">
   + Transaksi Baru
</a> 

<form method="GET" action="{{ route('transaksi.index') }}" class="row mb-3">

    <div class="col-md-3">
        <select name="filter" class="form-control">
            <option value="semua">Semua Transaksi</option>
            <option value="tanggal" 
                {{ request('filter') == 'tanggal' ? 'selected' : '' }}>
                Berdasarkan Tanggal
            </option>
        </select>
    </div>

    <div class="col-md-3">
        <input type="date" 
               name="tanggal" 
               class="form-control"
               value="{{ request('tanggal') }}">
    </div>

    <div class="col-md-2">
        <button class="btn btn-success w-100">Filter</button>
    </div>

</form>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Obat</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Laba</th>
            <th class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $key => $trx)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ date('d-m-Y', strtotime($trx->created_at)) }}</td>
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
            <td class="text-success">
                Rp {{ number_format($trx->laba) }}
            </td>
            <td class="text-center">
                <a href="{{ route('transaksi.show',$trx->id) }}" 
                   class="btn btn-info btn-sm">
                   Detail
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="100" class="text-center">Tidak ada transaksi</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $data->links() }}
</div>

@endsection

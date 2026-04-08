@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black">Laporan Bulanan</h3>

<a href="{{ route('laporan.bulanan.excel', ['bulan'=>request('bulan'),'tahun'=>request('tahun')]) }}" 
   class="btn btn-success mb-3">
   Export Excel
</a>

<form method="GET" class="row mb-3">
    <div class="col-md-3">
        <select name="bulan" class="form-control">
            @for($i=1; $i<=12; $i++)
                <option value="{{ $i }}" 
                {{ request('bulan') == $i ? 'selected' : '' }}>
                {{ date('F', mktime(0,0,0,$i,1)) }}
                </option>
            @endfor
        </select>
    </div>

    <div class="col-md-3">
        <input type="number" name="tahun" 
               class="form-control" 
               value="{{ request('tahun') ?? date('Y') }}">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary">Tampilkan</button>
    </div>
</form>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Obat</th>
            <th>Total</th>
            <th>Laba</th>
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
            <td>Rp {{ number_format($trx->total) }}</td>
            <td>Rp {{ number_format($trx->laba) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>

@if(count($data) > 0)
<div class="alert alert-success">
    <strong>Total Penjualan Bulan Ini:</strong> 
    Rp {{ number_format($data->sum('total')) }}
    <br>
    <strong>Total Laba Bulan Ini:</strong> 
    Rp {{ number_format($data->sum('laba')) }}
</div>
@endif

@endsection

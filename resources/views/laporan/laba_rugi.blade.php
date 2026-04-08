@extends('layouts.app')

@section('content')

<h3>Laporan Laba Rugi</h3>

<div class="row">

    <div class="col-md-4">
        <div class="card bg-primary text-white p-3">
            <h6>Total Penjualan</h6>
            <h4>Rp {{ number_format($totalPenjualan) }}</h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-dark p-3">
            <h6>Total Modal</h6>
            <h4>Rp {{ number_format($totalModal) }}</h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white p-3">
            <h6>Total Laba Bersih</h6>
            <h4>Rp {{ number_format($totalLaba) }}</h4>
        </div>
    </div>

</div>

@endsection

@extends('layouts.app')

@section('content')

<div class="container-fluid">

<h3 class="mb-4 fw-bold text-black">Dashboard Apotek</h3>

    {{-- Informasi tambahan --}}
<div class="row mt-5">

    <!-- Welcome -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4 p-4">
            <h5 class="fw-bold">Selamat Datang 👋</h5>
            <p class="text-muted mb-0">
                Halo <b>{{ Auth::user()->name }}</b>, selamat datang di sistem 
                <b>Manajemen Apotek</b>.
            </p>
        </div>
    </div>  
    
</div>

{{-- Dashboard khusus ADMIN --}}
@if(Auth::user()->role == 'admin')

<div class="row g-4">
    <!-- Total Hari Ini -->
    <div class="col-md-4">
        <div class="card shadow border-0 rounded-4 bg-success text-white p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <h6>Total Hari Ini</h6>
                    <h3 class="fw-bold">Rp {{ number_format($totalHariIni) }}</h3>
                </div>
                <i class="bi bi-cash-stack fs-1"></i>
            </div>
        </div>
    </div>

    <!-- Total Bulan -->
    <div class="col-md-4">
        <div class="card shadow border-0 rounded-4 bg-info text-white p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <h6>Total Bulan Ini</h6>
                    <h3 class="fw-bold">Rp {{ number_format($totalBulanIni) }}</h3>
                </div>
                <i class="bi bi-graph-up fs-1"></i>
            </div>
        </div>
    </div>

    <!-- Total Laba -->
    <div class="col-md-4">
        <div class="card shadow border-0 rounded-4 bg-warning text-dark p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <h6>Total Laba</h6>
                    <h3 class="fw-bold">Rp {{ number_format($totalLaba) }}</h3>
                </div>
                <i class="bi bi-wallet2 fs-1"></i>
            </div>
        </div>
    </div>
</div>

<hr class="my-5">

@endif


{{-- Dashboard untuk ADMIN & USER --}}
<div class="row g-4">

    <div class="col-md-4">
        <div class="card shadow-sm rounded-4 border-0 p-4">
            <h6>Jumlah Obat</h6>
            <h2 class="fw-bold text-primary">{{ $jumlahObat }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm rounded-4 border-0 p-4 bg-danger text-white">
            <h6>Obat Expired</h6>
            <h2 class="fw-bold">{{ $expired }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm rounded-4 border-0 p-4 bg-warning">
            <h6>Hampir Expired</h6>
            <h2 class="fw-bold">{{ $hampirExpired }}</h2>
        </div>
    </div>



</div>

</div>

@endsection
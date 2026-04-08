@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black">Detail Obat</h3>

        <a href="{{ route('obat.index') }}" class="btn btn-secondary">
            Kembali
        </a>

<div class="card">
    <div class="card-body">

        <div class="mb-3">
            <strong>Nama Obat :</strong><br>
            {{ $data->nama_obat }}
        </div>

        <div class="mb-3">
            <strong>Jenis Obat :</strong><br>
            {{ $data->jenis->nama_jenis ?? '-' }}
        </div>

        <div class="mb-3">
            <strong>Stok :</strong><br>
            {{ $data->stok }}
        </div>

        <div class="mb-3">
            <strong>Harga Beli :</strong><br>
            Rp {{ number_format($data->harga_beli) }}
        </div>

        <div class="mb-3">
            <strong>Harga Jual :</strong><br>
            Rp {{ number_format($data->harga_jual) }}
        </div>

        <div class="mb-3">
            <strong>Tanggal Kadaluarsa :</strong><br>
            {{ $data->tanggal_kadaluarsa }}
        </div>

        <div class="mb-3">
            <strong>Informasi Pemakaian :</strong><br>
            {{ $data->informasi_pemakaian }}
        </div>

        <div class="mb-3">
            <strong>Efek Samping :</strong><br>
            {{ $data->efek_samping }}
        </div>



    </div>
</div>

@endsection
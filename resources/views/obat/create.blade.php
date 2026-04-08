@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black">Tambah Obat</h3>

<a href="{{ route('obat.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<form action="{{ route('obat.store') }}" method="POST">
    @csrf

<div class="mb-3">
    <label>Nama Obat</label>
    <input type="text" name="nama_obat" class="form-control">
    
    @error('nama_obat')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

    <div class="mb-3">
        <label>Jenis</label>
        <select name="jenis_id" class="form-control">
            @foreach($jenis as $j)
                <option value="{{ $j->id }}">{{ $j->nama_jenis }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control">
    </div>

    <div class="mb-3">
        <label>Harga Beli</label>
        <input type="number" name="harga_beli" class="form-control">
    </div>

    <div class="mb-3">
        <label>Harga Jual</label>
        <input type="number" name="harga_jual" class="form-control">
    </div>

    <div class="mb-3">
        <label>Tanggal Kadaluarsa</label>
        <input type="date" name="tanggal_kadaluarsa" class="form-control">
    </div>

    <div class="mb-3">
        <label>Informasi Pemakaian</label>
        <textarea name="informasi_pemakaian" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Efek Samping</label>
        <textarea name="efek_samping" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>

</form>

@endsection

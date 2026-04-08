@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black">Tambah Jenis Obat</h3>

<a href="{{ route('obat.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<form action="{{ route('jenis-obat.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama Jenis</label>
        <input type="text" name="nama_jenis" class="form-control">
    
        @error('nama_jenis')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" 
                  class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>

</form>

@endsection

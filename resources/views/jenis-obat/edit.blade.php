@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black">Edit Data Jenis Obat</h3>

<a href="{{ route('jenis-obat.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<div class="card">
    <div class="card-body">
        <form action="{{ route('jenis-obat.update', $data->id) }}" 
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Jenis</label>
                <input type="text" 
                       name="nama_jenis" 
                       class="form-control @error('nama_jenis') is-invalid @enderror"
                       value="{{ old('nama_jenis', $data->nama_jenis) }}"
                       required>

                @error('nama_jenis')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" 
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          rows="3">{{ old('deskripsi', $data->deskripsi) }}</textarea>

                @error('deskripsi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">
                Update
            </button>
            <a href="{{ route('jenis-obat.index') }}" 
               class="btn btn-secondary">
               Batal
            </a>
        </form>
    </div>
</div>

@endsection
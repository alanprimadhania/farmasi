@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black">Edit Data Obat</h3>

<a href="{{ route('obat.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<div class="card">
    <div class="card-body">
        <form action="{{ route('obat.update', $data->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Obat</label>
                <input type="text" name="nama_obat" class="form-control" 
                       value="{{ old('nama_obat', $data->nama_obat) }}" required>
            </div>

            <div class="mb-3">
                <label>Jenis Obat</label>
                <select name="jenis_id" class="form-control" required>
                    <option value="">-- Pilih Jenis --</option>
                    @foreach($jenis as $j)
                        <option value="{{ $j->id }}"
                            {{ $data->jenis_id == $j->id ? 'selected' : '' }}>
                            {{ $j->nama_jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" 
                value="{{ old('stok', $data->stok) }}" required>
            </div>

            <div class="mb-3">
                 <label>Harga Beli</label>
                 <input type="number" name="harga_beli" class="form-control"
                 value="{{ old('harga_beli', $data->harga_beli) }}" required>
            </div>

            <div class="mb-3">
                <label>Harga Jual</label>
                <input type="number" name="harga_jual" class="form-control" 
                       value="{{ old('harga_jual', $data->harga_jual) }}" required>
            </div>

            <div class="mb-3">
                <label>Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluarsa" class="form-control" 
                       value="{{ old('tanggal_kadaluarsa', $data->tanggal_kadaluarsa) }}" required>
            </div>

            <div class="mb-3">
                <label>Informasi Pemakaian</label>
                <textarea name="pemakaian" class="form-control">{{ old('pemakaian', $data->informasi_pemakaian) }}</textarea>
            </div>

            <div class="mb-3">
                <label>Efek Samping</label>
                <textarea name="efek_samping" class="form-control">{{ old('efek_samping', $data->efek_samping) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>

@endsection
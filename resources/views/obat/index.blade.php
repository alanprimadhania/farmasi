@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black">Data Obat</h3>

@if(Auth::user()->isAdmin())
<a href="{{ route('obat.create') }}" class="btn btn-primary mb-3" style="background-color: #eb84a3;">Tambah Obat</a>
@endif

<table class="table table-bordered">
    
    <thead class="table-dark">
        <tr>
            <th>Nama</th>
            <th>Jenis</th>

            @if(Auth::user()->isAdmin())
            <th>Stok</th>
            @endif

            <th>Harga Jual</th>
            <th>Kadaluarsa</th>
            <th>Status</th>

            @if(Auth::user()->isAdmin())
            <th>Aksi</th>
            @endif
        </tr>
    </thead>

    <tbody>
        @foreach($data as $obat)
        <tr @if($obat->isExpired()) class="table-danger" @endif>

            <td>{{ $obat->nama_obat }}</td>
            <td>{{ $obat->jenis->nama_jenis }}</td>

            @if(Auth::user()->role === 'admin')
            <td>{{ $obat->stok }}</td>
            @endif

            <td>Rp {{ number_format($obat->harga_jual) }}</td>
            <td>{{ $obat->tanggal_kadaluarsa }}</td>

            <td>
                @if($obat->isExpired())
                    <span class="badge bg-danger">Expired</span>
                @elseif($obat->isNearExpired())
                    <span class="badge bg-warning">Hampir Expired</span>
                @else
                    <span class="badge bg-success">Aman</span>
                @endif
            </td>
            

            @if(Auth::user()->role === 'admin')
            <td>
                <a href="{{ route('obat.show',$obat->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('obat.edit',$obat->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('obat.destroy',$obat->id) }}" method="POST" class="d-inline"
      onsubmit="return confirm('Yakin ingin menghapus obat {{ $obat->nama_obat }}?')">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger btn-sm">Hapus</button>
</form>
            </td>
            @endif

        </tr>
        @endforeach
    </tbody>

</table>

<div class="mt-3">
    {{ $data->links() }}
</div>

@endsection
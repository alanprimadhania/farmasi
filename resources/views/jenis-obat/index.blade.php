@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black" >Data Jenis Obat</h3>

@if(Auth::user()->role != 'user')
<a href="{{ route('jenis-obat.create') }}" 
   class="btn btn-primary mb-3" style="background-color: #eb84a3;">
   + Tambah Jenis
</a>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Jenis</th>
            <th>Deskripsi</th>

            @if(Auth::user()->role != 'user')
            <th>Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse($data as $key => $jenis)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $jenis->nama_jenis }}</td>
            <td>{{ $jenis->deskripsi }}</td>

            @if(Auth::user()->role != 'user')
            <td>
                <a href="{{ route('jenis-obat.edit',$jenis->id) }}" 
                   class="btn btn-warning btn-sm">Edit</a>

              <form action="{{ route('jenis-obat.destroy',$jenis->id) }}" 
                 method="POST" 
                 class="d-inline"
                 onsubmit="return confirm('Yakin ingin menghapus jenis obat {{ $jenis->nama_jenis }}?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>
            </td>
            @endif
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">
                Belum ada data
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $data->links() }}
</div>

@endsection
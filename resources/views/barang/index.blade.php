@extends('layouts.app')
@include('includes.navbar')
@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Daftar Barang</h1>
                <a href="{{ route('barang.create') }}" class="btn btn-primary">+ Tambah Barang</a>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <strong>Sukses!</strong> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Harga Barang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barangs as $barang)
                                <tr>
                                    <td>{{ $barang->Kode_Barang }}</td>
                                    <td>{{ $barang->Nama_Barang }}</td>
                                    <td>Rp {{ number_format($barang->Harga_Barang, 2, ',', '.') }}</td>
                                    <td>
                                        <a href="{{ route('barang.edit', $barang->Kode_Barang) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('barang.destroy', $barang->Kode_Barang) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-center">
                        {{ $barangs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@include('includes.navbar')
@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Daftar Penjualan</h1>
                <a href="{{ route('penjualan.create') }}" class="btn btn-primary">+ Tambah Penjualan</a>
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
                                <th>Faktur</th>
                                <th>No Pelanggan</th>
                                <th>Nama Pelanggan</th>
                                <th>Tanggal Penjualan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($penjualans as $penjualan)
                                <tr>
                                    <td>{{ $penjualan->Faktur }}</td>
                                    <td>{{ $penjualan->No_Pelanggan }}</td>
                                    <td>{{ $penjualan->pelanggan->Nama_Pelanggan ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($penjualan->Tanggal_Penjualan)->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('penjualan.edit', $penjualan->Faktur) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('penjualan.destroy', $penjualan->Faktur) }}" method="POST" style="display:inline;">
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
                        {{ $penjualans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

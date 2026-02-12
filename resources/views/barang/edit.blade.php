@extends('layouts.app')
@include('includes.navbar')
@section('content')
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Edit Barang</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('barang.update', $barangs->Kode_Barang) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="Nama_Barang" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control @error('Nama_Barang') is-invalid @enderror" 
                                id="Nama_Barang" name="Nama_Barang" value="{{ $barangs->Nama_Barang }}" required>
                            @error('Nama_Barang')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Harga_Barang" class="form-label">Harga Barang</label>
                            <input type="number" step="0.01" class="form-control @error('Harga_Barang') is-invalid @enderror" 
                                id="Harga_Barang" name="Harga_Barang" value="{{ $barangs->Harga_Barang }}" required>
                            @error('Harga_Barang')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

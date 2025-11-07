@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="card">
        <h5 class="card-header">Tambah Produk</h5>
        <div class="card-body">
            <form action="{{ route('produk.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" class="form-control" name="nama_produk" id="nama_produk"
                        value="{{ old('nama_produk') }}" placeholder="Masukkan nama produk">
                    @error('nama_produk')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ukuran</label>
                    <input type="text" class="form-control" name="ukuran"
                        value="{{ old('ukuran') }}" placeholder="Masukkan ukuran produk">
                    @error('ukuran')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Warna</label>
                    <input type="text" class="form-control" name="warna"
                        placeholder="Masukkan warna produk">
                    @error('warna')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" class="form-control" name="stok"
                        value="{{ old('stok') }}" placeholder="Masukkan jumlah stok produk">
                    @error('stok')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Diskon</label>
                    <input type="number" step="0.01" class="form-control" name="diskon"
                        value="{{ old('diskon') }}" placeholder="Masukkan diskon produk (misal: 10.00)">
                    @error('diskon')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a class="btn btn-warning" href="{{ route('produk.index') }}">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection

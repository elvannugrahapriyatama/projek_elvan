@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="card">
        <h5 class="card-header">Tambah Pelanggan</h5>
        <div class="card-body">
            <form action="{{ route('kasir.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" class="form-control" name="nama_pelanggan" id="nama_pelanggan"
                        value="{{ old('nama_pelanggan') }}" placeholder="Masukkan nama kasir">
                    @error('nama_pelanggan')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <input type="text" class="form-control" name="alamat"
                        value="{{ old('alamat') }}" placeholder="Masukkan alamat">
                    @error('alamat')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">No tlp</label>
                    <input type="no_tlp" class="form-control" name="no_tlp"
                        placeholder="Masukkan no_tlp">
                    @error('no_tlp')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email"
                        placeholder="Masukkan email">
                    @error('email')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a class="btn btn-warning" href="{{ route('pelanggan.index') }}">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection

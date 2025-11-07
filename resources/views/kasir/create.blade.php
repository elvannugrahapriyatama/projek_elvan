@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="card">
        <h5 class="card-header">Tambah Kasir</h5>
        <div class="card-body">
            <form action="{{ route('kasir.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Kasir</label>
                    <input type="text" class="form-control" name="nama_kasir" id="nama_kasir"
                        value="{{ old('nama_kasir') }}" placeholder="Masukkan nama kasir">
                    @error('nama_kasir')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username"
                        value="{{ old('username') }}" placeholder="Masukkan username">
                    @error('username')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password"
                        placeholder="Masukkan password">
                    @error('password')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a class="btn btn-warning" href="{{ route('kasir.index') }}">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection

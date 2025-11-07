@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"></h1>
                </div><div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Pelanggan</a></li>
                        <li class="breadcrumb-item active">Nama Pelanggan</li>
                    </ol>
                </div></div></div></div>
    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Pelanggan</h3>
                    </div>
                    <div class="card-body">
                    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nama_pelanggan" class="form-label">Name</label>
                            <input type="text" class="form-control" nama_pelanggan="nama_pelanggan" id="nama_pelanggan"
                                aria-describedby="helpId" placeholder="" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" />
                            @error('nama_pelanggan')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">alamat</label>
                            <input type="text" class="form-control" alamat="alamat" id="alamat"
                                aria-describedby="helpId" placeholder="" value="{{ old('alamat', $alamat->alamat) }}" />
                            @error('alamat')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="no_tlp" class="form-label">no_tlp</label>
                            <input type="no_tlp" class="form-control" name="no_tlp" id="no_tlp"
                                aria-describedby="helpId" placeholder="" />
                            @error('no_tlp')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                         <div class="mb-3">
                            <label for="email" class="form-label">email</label>
                            <input type="text" class="form-control" email="email" id="email"
                                aria-describedby="helpId" placeholder="" value="{{ old('email', $email->email) }}" />
                            @error('email')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a class="btn btn-warning" href="{{ route('kasir.index') }}">Kembali ke Halaman Kas</a>
                    </form>
                </div>
            </div>
        </div>
      </div>
</section>
</div>
@endsection

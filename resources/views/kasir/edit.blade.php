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
                        <li class="breadcrumb-item"><a href="#">Kasir</a></li>
                        <li class="breadcrumb-item active">Nama Kasir</li>
                    </ol>
                </div></div></div></div>
    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Kasir</h3>
                    </div>
                    <div class="card-body">
                    <form action="{{ route('kasir.update', $kasir->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nama_kasir" class="form-label">Name</label>
                            <input type="text" class="form-control" nama_kasir="nama_kasir" id="nama_kasir"
                                aria-describedby="helpId" placeholder="" value="{{ old('nama_kasir', $kasir->nama_kasir) }}" />
                            @error('nama_kasir')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="user_name" class="form-label">user_name</label>
                            <input type="text" class="form-control" nama_kasir="user_name" id="user_name"
                                aria-describedby="helpId" placeholder="" value="{{ old('user_name', $kasir->user_name) }}" />
                            @error('user_name')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" id="password"
                                aria-describedby="helpId" placeholder="" />
                            @error('password')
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

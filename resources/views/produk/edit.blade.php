@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Produk</a></li>
                        <li class="breadcrumb-item active">Nama Produk</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Produk</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="nama_produk" class="form-label">Nama Produk</label>
                                <input type="text" class="form-control" name="nama_produk" id="nama_produk"
                                    aria-describedby="helpId" placeholder="" value="{{ old('nama_produk', $produk->nama_produk) }}" />
                                @error('nama_produk')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="ukuran" class="form-label">Ukuran</label>
                                <input type="text" class="form-control" name="ukuran" id="ukuran"
                                    aria-describedby="helpId" placeholder="" value="{{ old('ukuran', $produk->ukuran) }}" />
                                @error('ukuran')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="warna" class="form-label">Warna</label>
                                <input type="text" class="form-control" name="warna" id="warna"
                                    aria-describedby="helpId" placeholder="" value="{{ old('warna', $produk->warna) }}" />
                                @error('warna')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" class="form-control" name="stok" id="stok"
                                    aria-describedby="helpId" value="{{ old('stok', $produk->stok) }}" />
                                @error('stok')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="diskon" class="form-label">Diskon</label>
                                <input type="number" step="0.01" class="form-control" name="diskon" id="diskon"
                                    aria-describedby="helpId" value="{{ old('diskon', $produk->diskon) }}" />
                                @error('diskon')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a class="btn btn-warning" href="{{ route('produk.index') }}">Kembali ke Halaman Produk</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection

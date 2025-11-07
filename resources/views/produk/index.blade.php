          @extends('layouts.master')
          @section('content')
          <div class="dashboard-ecommerce">
                <div class="container-fluid dashboard-content ">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="page-header">
                                <h2 class="pageheader-title">E-commerce Dashboard Template </h2>
                                <div class="page-breadcrumb">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">Dashboard</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">E-Commerce Dashboard Template</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                             <div class="card-header">
                                @if (session('success'))
                                    <div class="alert alert-info">
                                        {{session('success')}}
                                    </div>
                                @endif
                                <h3>Table Produk
                                    <a class="btn btn-primary" href="{{ route('produk.create')}}">produk</a>
                                </h3>
                            </div>

                    <div class="ecommerce-widget">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body p-0">
                                        <div class="container">
                                        <div class="table-responsive">
                                            <table class="table" id="dataTable">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">No</th>
                                                        <th class="border-0">Nama produk</th>
                                                        <th class="border-0">Ukuran</th>
                                                        <th class="border-0">Warna</th>
                                                        <th class="border-0">Stok</th>
                                                        <th class="border-0">diskon</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($produk as $item)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $item->nama_produk }}</td>
                                                        <td>{{ $item->ukuran }}</td>
                                                        <td>{{ $item->warna }}</td>
                                                         <td>{{ $item->stok }}</td>
                                                          <td>{{ $item->diskon }}</td>
                                                        <td>
                                                            <a class="btn btn-warning" href="{{ route('produk.edit', $item->id) }}">Edit</a>
                                                            <a class="btn btn-danger" onclick="return confirm('Yakin mau hapus data ini ?')" href="{{ route('produk.destroy', $item->id) }}">Hapus</a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection

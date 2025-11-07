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
                                <h3>Table Pelanggan
                                    <a class="btn btn-primary" href="{{ route('pelanggan.create')}}">pelanggan</a>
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
                                                        <th class="border-0">Nama pelanggan</th>
                                                        <th class="border-0">Alamat</th>
                                                        <th class="border-0">No tlp</th>
                                                        <th class="border-0">Email</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($pelanggan as $item)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $item->nama_pelanggan }}</td>
                                                        <td>{{ $item->alamat }}</td>
                                                        <td>{{ $item->no_tlp }}</td>
                                                        <td>{{ $item->email }}</td>
                                                        <td>
                                                            <a class="btn btn-warning" href="{{ route('pelanggan.edit', $item->id) }}">Edit</a>
                                                            <a class="btn btn-danger" onclick="return confirm('Yakin mau hapus data ini ?')" href="{{ route('pelanggan.destroy', $item->id) }}">Hapus</a>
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

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ url('kategori-items') }}">Kategori Items</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail {{ $data->kode }}</li>
                </ol>
            </nav>
            <div class="form-group mb-2 d-flex gap-2">
                <a href="{{url('kategori-items')}}" class="btn btn-secondary btn-sm">← Kembali ke Daftar Kategori</a>
                <a href="{{url('kategori-items/export-pdf')}}/{{$data->id}}" class="btn btn-success btn-sm">Download PDF</a>
            </div>
            <div class="card">
                <div class="card-header">Detail Kategori Item</div>

                <div class="card-body">
                    <table class="table table-borderless mb-3">
                        <tr>
                            <th style="width: 160px;">Kode Kategori</th>
                            <td style="width: 10px;">:</td>
                            <td>{{$data->kode}}</td>
                        </tr>
                        <tr>
                            <th>Nama Kategori</th>
                            <td>:</td>
                            <td>{{$data->nama}}</td>
                        </tr>
                    </table>

                    <h5 class="mt-3 mb-2">Daftar Master Items dengan Kategori Ini</h5>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Jenis</th>
                                <th>Supplier</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data->masterItems as $idx => $item)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><a href="{{ url('master-items/view/' . $item->kode) }}">{{ $item->kode }}</a></td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->jenis }}</td>
                                <td>{{ $item->supplier }}</td>
                                <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format(round($item->harga_beli + $item->harga_beli * $item->laba / 100), 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada item pada kategori ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        <a class="btn btn-info" href="{{url('kategori-items/form/edit')}}/{{$data->id}}">Edit</a>
                        <a class="btn btn-danger" href="{{url('kategori-items/delete')}}/{{$data->id}}" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ url('master-items') }}">Master Items</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $method == 'new' ? 'Tambah Baru' : 'Edit Item' }}</li>
                </ol>
            </nav>
            <div class="form-group mb-2">
                <a href="{{url('master-items')}}" class="btn btn-secondary btn-sm">← Kembali ke Daftar Item</a>
            </div>
            <div class="card">

                @if($method == 'new')
                <div class="card-header">Buat Master Item Baru</div>
                @else
                <div class="card-header">Edit Master Item</div>
                @endif

                <div class="card-body">
                    @include('master_items.form.form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection
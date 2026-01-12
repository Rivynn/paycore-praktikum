@extends('adminlte::page')

@section('title', 'Data Jabatan')
@section('plugins.Datatables', true)

@section('content_header')
    <h1 class="m-0 text-dark">Data Jabatan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h2 class="card-title"><strong>Table Data Jabatan</strong></h2>
                    <div class="form-group float-right">
                        <a href="{{ route('admin.positions.create') }}" class="btn btn-primary btn-md"> Tambah Jabatan</a>
                        <a href="{{ route('admin.positions.print.pdf') }}" class="btn btn-success btn-md"> Print Jabatan</a>
                        <a href="{{ route('admin.positions.chart') }}" class="btn btn-danger btn-md"> Grafik Jabatan</a>
                        <a href="{{ route('admin.positions.export.excel') }}" class="btn btn-info btn-md"> Export Excel</a>
                    </div>
                </div>

                <div class="card-body">
                    {{ $dataTable->table() }}
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush

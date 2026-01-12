@extends('adminlte::page')

@section('title', 'Data Jabatan')

@section('content_header')
<h1 class="m-0 text-dark">Data Jabatan</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h3 class="card-title"><strong>Edit Data Jabatan</strong></h3>
            </div>

            <div class="card-body">


                <form action="{{ route('admin.positions.update', $position->id) }}" method="post">
                    @method('PUT')
                    @csrf
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>Oops!</strong> Mohon Perbaiki Error berikut
                        </div>
                    @endif
                    <div class="form-group row">
                        <label class="form-label col-sm-2">Nama Jabatan</label>
                        <div class="col-sm-4">
                            <div class="input-group">
                                <input type="text" name="name" placeholder="Manager Produksi" class="form-control @error("name") is-invalid @enderror"
                                       value="{{ isset($position) ? $position->name : old('name') }}" required>
                            </div>
                        </div>

                        <label class="form-label col-sm-2">Gaji Pokok</label>
                        <div class="col-sm-4">
                            <input type="number" name="base_salary" placeholder="Rp.0" class="form-control @error("base_salary") is-invalid @enderror"
                                   value="{{ isset($position) ? $position->base_salary : old('base_salary') }}" required>
                            @error("base_salary")
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="form-label col-sm-2">Tunjangan Jabatan</label>
                        <div class="col-sm-4">
                            <div class="input-group">
                                <input type="number" name="position_allowance" placeholder="Rp.0" class="form-control @error("position_allowance") is-invalid @enderror"
                                       value="{{ isset($position) ? $position->position_allowance : old('position_allowance') }}" required>
                                @error("position_allowance")
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <label class="form-label col-sm-2">Insentif Uang Makan</label>
                        <div class="col-sm-4">
                            <div class="input-group">
                                <input type="number" name="meal_allowance" placeholder="Rp.0" class="form-control @error("meal_allowance") is-invalid @enderror"
                                       value="{{ isset($position) ? $position->meal_allowance : old('meal_allowance') }}" required>
                                @error("meal_allowance")
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-center">
                        <button type="submit" class="btn btn-info" id="simpan">SIMPAN</button>
                        <a href="{{ route('admin.positions.index') }}" class="btn btn-danger">BATAL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

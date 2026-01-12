
@extends('adminlte::page')

@section('title', 'Data Pengguna')

@section('content_header')
    <h1 class="m-0 text-dark">Data Pengguna</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><strong>Tambah Data Pengguna</strong></h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.users.store') }}" method="post">
                        @csrf

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <strong>Oops!</strong> Mohon Perbaiki Error berikut
                            </div>
                        @endif
                        <div class="form-group row">
                            <label class="form-label col-sm-2">Nama Lengkap</label>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <input type="text" name="name" placeholder="Masukkan Nama Lengkap" class="form-control @error("name") is-invalid @enderror" value="{{ old('name') }}" required>
                                    @error("name")
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <label class="form-label col-sm-2">Email</label>
                            <div class="col-sm-4">
                                <input type="email" name="email" placeholder="Masukkan Email" class="form-control @error("email") is-invalid @enderror" value="{{ old('email') }}" required>
                                @error("email")
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="form-label col-sm-2">Password</label>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <input type="password" name="password" placeholder="Masukkan Password" class="form-control @error("password") is-invalid @enderror" value="{{ old('password') }}" required>
                                    @error("password")
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <label class="form-label col-sm-2">Level</label>
                            <div class="col-sm-4">
                                <select name="level" class="form-control @error("level") is-invalid @enderror" required>
                                    <option value="" selected disabled>-- Pilih Level -</option>

                                    @foreach(\App\Enums\UserLevel::cases() as $level)
                                        <option value="{{ $level->value }}">
                                            {{ $level->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error("level")
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <button type="submit" class="btn btn-info" id="simpan">SIMPAN</button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-danger">BATAL</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

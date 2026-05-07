@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title"> Edit Admin </h3>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.update', $data->id_admin) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="{{ $data->username }}" class="form-control">
                </div>

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ $data->nama }}" class="form-control">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control">
                    <small>Kosongkan jika tidak diubah</small>
                </div>

                <button class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</div>

@endsection
@extends('layout')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">Tambah User</div>
    <div class="card-body">

        <form action="{{ url('/user') }}" method="POST">
            @csrf

            <label>Nama</label>
            <input type="text" name="name" class="form-control mb-3">

            <label>Email</label>
            <input type="email" name="email" class="form-control mb-3">

            <label>Password</label>
            <input type="password" name="password" class="form-control mb-4">

            <button class="btn btn-success">Simpan</button>
        </form>

    </div>
</div>
@endsection

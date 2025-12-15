@extends('layout')

@section('content')
<div class="card">
    <div class="card-header bg-warning">Edit User</div>
    <div class="card-body">

        <form action="{{ url('/user/'.$user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama</label>
            <input type="text" name="name" class="form-control mb-3" value="{{ $user->name }}">

            <label>Email</label>
            <input type="email" name="email" class="form-control mb-3" value="{{ $user->email }}">

            <label>Password (isi jika ingin ubah)</label>
            <input type="password" name="password" class="form-control mb-4">

            <button class="btn btn-success">Update</button>
        </form>

    </div>
</div>
@endsection

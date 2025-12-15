@extends('layout')

@section('content')
<div class="card shadow-sm">
  <div class="card-header bg-warning text-white">
    <h5 class="mb-0">Edit User</h5>
  </div>
  <div class="card-body">
    <form action="{{ url('/user/'.$user->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Nama</label>
          <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Password Baru</label>
          <input type="password" name="password" class="form-control">
          <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
        </div>
        <div class="col-md-6">
          <label class="form-label">Foto Profile</label>
          @if($user->image)
            <div class="mb-2">
              <img src="{{ asset($user->image) }}" alt="Profile" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid #A27858;">
            </div>
          @endif
          <input type="file" name="image" class="form-control" accept="image/*">
          <small class="text-muted">Format: JPG, PNG (Max 2MB)</small>
        </div>
      </div>

      <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success me-2">Update</button>
        <a href="{{ url('/user') }}" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </div>
</div>
@endsection


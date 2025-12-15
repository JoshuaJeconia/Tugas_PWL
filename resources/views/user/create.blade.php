@extends('layout')

@section('content')
<div class="card shadow-sm">
  <div class="card-header bg-dark text-white">
    <h5 class="mb-0">Tambah User Baru</h5>
  </div>
  <div class="card-body">
    <form action="{{ url('/user') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Nama</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
          <small class="text-muted">Minimal 6 karakter</small>
        </div>
        <div class="col-md-6">
          <label class="form-label">Foto Profile</label>
          <input type="file" name="image" class="form-control" accept="image/*">
          <small class="text-muted">Format: JPG, PNG (Max 2MB)</small>
        </div>
      </div>

      <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success me-2">Simpan</button>
        <a href="{{ url('/user') }}" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </div>
</div>
@endsection


@extends('layout')

@section('content')
<div class="card">
  <div class="card-header bg-dark text-white">
    <h5 class="mb-0">Tambah Lagu Baru</h5>
  </div>
  <div class="card-body">
    <form action="{{ url('/song/save') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="row mb-3">
        <div class="col-md-6">
          <label>Judul Lagu</label>
          <input type="text" name="title" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Artis</label>
          <input type="text" name="artist" class="form-control" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label>Album</label>
          <input type="text" name="album" class="form-control">
        </div>
        <div class="col-md-6">
          <label>Genre</label>
          <input type="text" name="genre" class="form-control">
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-4">
          <label>Tahun Rilis</label>
          <input type="number" name="release_year" class="form-control">
        </div>
        <div class="col-md-4">
          <label>Durasi (detik)</label>
          <input type="number" name="duration" class="form-control">
        </div>
        <div class="col-md-4">
          <label>Poster Lagu</label>
          <input type="file" name="poster" class="form-control" accept="image/*">
        </div>
      </div>

      <div class="mb-3">
        <label>Rating</label>
        <input type="number" step="0.1" name="rating" class="form-control">
      </div>

      <button type="submit" class="btn btn-success">Simpan</button>
      <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection

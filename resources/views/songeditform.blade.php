@extends('layout')

@section('content')
<div class="card shadow-sm">
  <div class="card-header bg-warning text-white">
    <h5 class="mb-0">Edit Lagu</h5>
  </div>
  <div class="card-body">
    <form action="{{ url('/song/update/'.$song->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="row mb-3">
        <div class="col-md-6">
          <label>Judul Lagu</label>
          <input type="text" name="title" class="form-control" value="{{ $song->title }}" required>
        </div>
        <div class="col-md-6">
          <label>Artis</label>
          <input type="text" name="artist" class="form-control" value="{{ $song->artist }}" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label>Album</label>
          <input type="text" name="album" class="form-control" value="{{ $song->album }}">
        </div>
        <div class="col-md-6">
          <label>Genre</label>
          <input type="text" name="genre" class="form-control" value="{{ $song->genre }}">
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-3">
          <label>Tahun Rilis</label>
          <input type="number" name="release_year" class="form-control" value="{{ $song->release_year }}">
        </div>
        <div class="col-md-3">
          <label>Durasi (detik)</label>
          <input type="number" name="duration" class="form-control" value="{{ $song->duration }}">
        </div>
        <div class="col-md-3">
          <label>Poster Lagu</label>
          <input type="file" name="poster" class="form-control" accept="image/*">
        </div>
        <div class="col-md-3">
          @if($song->poster)
            <label class="d-block">Preview</label>
            <img src="{{ asset($song->poster) }}" alt="poster" width="100" class="rounded shadow-sm">
          @else
            <label class="d-block text-muted mt-4">Belum ada poster</label>
          @endif
        </div>
      </div>

      <div class="mb-3">
        <label>Rating</label>
        <input type="number" step="0.1" name="rating" class="form-control" value="{{ $song->rating }}">
      </div>

      <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success me-2">Update</button>
        <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </div>
</div>
@endsection

@extends('layout')

@section('content')
<style>
  .action-buttons .btn {
    min-width: 38px;
    padding: 0.25rem 0.5rem;
    transition: all 0.2s ease;
  }
  .action-buttons .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
  }
</style>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="fw-semibold">Daftar Lagu</h3>
  <a href="{{ url('/addsong') }}" class="btn btn-primary">+ Tambah Lagu</a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table id="songsTable" class="table table-striped table-bordered align-middle">
  <thead class="table-dark text-center">
    <tr>
      <th>No</th>
      <th>Judul</th>
      <th>Artis</th>
      <th>Album</th>
      <th>Genre</th>
      <th>Tahun</th>
      <th>Durasi</th>
      <th>Poster</th>
      <th>Rating</th>
      <th>Aksi</th> <!-- ✅ kolom untuk Edit dan Delete -->
    </tr>
  </thead>
  <tbody>
    @foreach($songs as $index => $song)
    <tr>
      <td class="text-center">{{ $index + 1 }}</td>
      <td>{{ $song->title }}</td>
      <td>{{ $song->artist }}</td>
      <td>{{ $song->album }}</td>
      <td>{{ $song->genre }}</td>
      <td class="text-center">{{ $song->release_year }}</td>
      <td class="text-center">{{ $song->duration }}s</td>
      <td class="text-center">
        @if($song->poster)
          <img src="{{ asset($song->poster) }}" alt="poster" width="60" class="rounded shadow-sm">
        @else
          <small class="text-muted">Belum ada</small>
        @endif
      </td>
      <td class="text-center">{{ $song->rating }}</td>

      <!-- 🎯 Tombol Edit & Delete -->
      <td class="text-center">
        <div class="d-flex gap-1 justify-content-center action-buttons">
          <a href="{{ url('/song/edit/'.$song->id) }}" class="btn btn-warning btn-sm" title="Edit">
            <i class="bi bi-pencil-square"></i>
          </a>

          <form action="{{ url('/song/delete/'.$song->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"
              onclick="return confirm('Yakin mau hapus lagu ini?')" title="Hapus">
              <i class="bi bi-trash"></i>
            </button>
          </form>
        </div>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection

@push('scripts')
<script>
  $(document).ready(function() {
    $('#songsTable').DataTable();
  });
</script>
@endpush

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
  <h3 class="fw-semibold">Daftar User</h3>
  <a href="{{ url('/user/create') }}" class="btn btn-primary">+ Tambah User</a>
</div>

<table id="usersTable" class="table table-striped table-bordered align-middle">
  <thead class="table-dark text-center">
    <tr>
      <th>No</th>
      <th>Foto</th>
      <th>Nama</th>
      <th>Email</th>
      <th>Tanggal Dibuat</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($users as $index => $user)
    <tr>
      <td class="text-center">{{ $index + 1 }}</td>
      <td class="text-center">
        @if($user->image)
          <img src="{{ asset($user->image) }}" alt="Profile" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #A27858;">
        @else
          <div style="width: 50px; height: 50px; border-radius: 50%; background: #A27858; display: inline-flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
            {{ strtoupper(substr($user->name, 0, 1)) }}
          </div>
        @endif
      </td>
      <td>{{ $user->name }}</td>
      <td>{{ $user->email }}</td>
      <td class="text-center">{{ $user->created_at->format('d/m/Y') }}</td>

      <!-- 🎯 Tombol Edit & Delete -->
      <td class="text-center">
        <div class="d-flex gap-1 justify-content-center action-buttons">
          <a href="{{ url('/user/'.$user->id.'/edit') }}" class="btn btn-warning btn-sm" title="Edit">
            <i class="bi bi-pencil-square"></i>
          </a>

          <form action="{{ url('/user/'.$user->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"
              onclick="return confirm('Yakin mau hapus user ini?')" title="Hapus">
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
    $('#usersTable').DataTable();
  });
</script>
@endpush


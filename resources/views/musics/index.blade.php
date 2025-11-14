@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Daftar Musik</h3>
  <a href="{{ route('musics.create') }}" class="btn btn-success" dusk="create-music">Tambah Musik</a>
</div>

@if($musics->count())
<table class="table table-bordered">
  <thead>
    <tr>
      <th>Judul</th><th>Artis</th><th>Album</th><th>Durasi</th><th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($musics as $music)
    <tr>
      <td>{{ $music->title }}</td>
      <td>{{ $music->artist }}</td>
      <td>{{ $music->album }}</td>
      <td>{{ $music->duration }}</td>
      <td>
        <a href="{{ route('musics.edit', $music) }}" class="btn btn-warning btn-sm" dusk="edit-{{ $music->id }}">Edit</a>
        <form method="POST" action="{{ route('musics.destroy', $music) }}" class="d-inline">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" dusk="delete-{{ $music->id }}">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@else
<p dusk="no-data">Belum ada data musik.</p>
@endif
@endsection

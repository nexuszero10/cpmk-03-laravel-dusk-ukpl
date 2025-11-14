@extends('layouts.app')
@section('content')
<h3>Tambah Musik</h3>
<form method="POST" action="{{ route('musics.store') }}">
  @csrf
  <div class="mb-3"><label>Judul</label><input name="title" class="form-control" required dusk="title"></div>
  <div class="mb-3"><label>Artis</label><input name="artist" class="form-control" dusk="artist"></div>
  <div class="mb-3"><label>Album</label><input name="album" class="form-control" dusk="album"></div>
  <div class="mb-3"><label>Durasi (detik)</label><input type="number" name="duration" class="form-control" dusk="duration"></div>
  <div class="mb-3"><label>Deskripsi</label><textarea name="description" class="form-control" dusk="description"></textarea></div>
  <button class="btn btn-primary" dusk="save">Simpan</button>
</form>
@endsection

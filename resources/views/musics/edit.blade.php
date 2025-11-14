@extends('layouts.app')
@section('content')
<h3>Edit Musik</h3>
<form method="POST" action="{{ route('musics.update', $music) }}">
  @csrf
  @method('PUT')
  <div class="mb-3"><label>Judul</label><input name="title" value="{{ $music->title }}" class="form-control" required dusk="title"></div>
  <div class="mb-3"><label>Artis</label><input name="artist" value="{{ $music->artist }}" class="form-control" dusk="artist"></div>
  <div class="mb-3"><label>Album</label><input name="album" value="{{ $music->album }}" class="form-control" dusk="album"></div>
  <div class="mb-3"><label>Durasi (detik)</label><input type="number" name="duration" value="{{ $music->duration }}" class="form-control" dusk="duration"></div>
  <div class="mb-3"><label>Deskripsi</label><textarea name="description" class="form-control" dusk="description">{{ $music->description }}</textarea></div>
  <button class="btn btn-primary" dusk="update">Update</button>
</form>
@endsection

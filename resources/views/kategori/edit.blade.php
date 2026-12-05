@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container-fluid">
    <h3>Edit Kategori Materi</h3>

    <form action="{{ route('kategori.update', $kategori->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori"
                   class="form-control"
                   value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Mata Pelajaran</label>
            <select name="mata_pelajaran_id"
                    class="form-control" required>
                @foreach($mataPelajaran as $mapel)
                    <option value="{{ $mapel->id }}"
                        {{ $kategori->mata_pelajaran_id == $mapel->id ? 'selected' : '' }}>
                        {{ $mapel->nama_mapel }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi"
                      class="form-control"
                      rows="3">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('kategori.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
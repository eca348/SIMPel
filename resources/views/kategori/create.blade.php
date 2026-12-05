@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="container-fluid">
    <h3>Tambah Kategori Materi</h3>

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori"
                   class="form-control"
                   value="{{ old('nama_kategori') }}" required>
        </div>

        <div class="mb-3">
            <label>Mata Pelajaran</label>
            <select name="mata_pelajaran_id"
                    class="form-control" required>
                <option value="">-- Pilih Mata Pelajaran --</option>
                @foreach($mataPelajaran as $mapel)
                    <option value="{{ $mapel->id }}">
                        {{ $mapel->nama_mapel }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi"
                      class="form-control"
                      rows="3">{{ old('deskripsi') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="{{ route('kategori.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
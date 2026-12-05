@extends('layouts.app')

@section('title', 'Tambah Materi')

@section('content')
<div class="container-fluid">

    <h3 class="mb-4">Tambah Materi Pembelajaran</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>
                    <select name="mata_pelajaran_id" class="form-select" required>
                        <option value="">Pilih Mata Pelajaran</option>
                        @foreach($mataPelajaran as $mapel)
                            <option value="{{ $mapel->id }}">
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                    @error('mata_pelajaran_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategori as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Materi</label>
                    <input type="text" name="judul_materi"
                           class="form-control"
                           value="{{ old('judul_materi') }}" required>
                    @error('judul_materi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload File Materi</label>
                    <input type="file" name="file_materi"
                           class="form-control"
                           accept=".pdf,.doc,.docx,.ppt,.pptx" required>
                    <small class="text-muted">
                        Format PDF, Word, atau PowerPoint. Maksimal 10 MB.
                    </small>
                    @error('file_materi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Materi
                </button>

                <a href="{{ route('materi.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
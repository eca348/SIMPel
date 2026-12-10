@extends('layouts.app')

@section('title', 'Tambah Materi')

@section('content')
<div class="container-fluid">

    <h3 class="mb-4">Tambah Materi Pembelajaran</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data yang dimasukkan!</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('materi.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- Mata Pelajaran --}}
                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>

                    <select name="mata_pelajaran_id"
                            class="form-select" required>

                        <option value="">Pilih Mata Pelajaran</option>

                        @foreach ($mataPelajaran as $mapel)
                            <option value="{{ $mapel->id }}"
                                {{ old('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Kategori --}}
                <div class="mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="kategori_id"
                            class="form-select" required>

                        <option value="">Pilih Kategori</option>

                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Judul Materi --}}
                <div class="mb-3">
                    <label class="form-label">Judul Materi</label>

                    <input type="text"
                           name="judul_materi"
                           class="form-control"
                           value="{{ old('judul_materi') }}"
                           placeholder="Masukkan judul materi"
                           required>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>

                    <textarea name="deskripsi"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan deskripsi materi">{{ old('deskripsi') }}</textarea>
                </div>

                {{-- File Materi --}}
                <div class="mb-3">
                    <label class="form-label">Upload File Materi</label>
                    <input type="file"
                           name="file_materi"
                           class="form-control"
                           accept=".pdf,.doc,.docx,.ppt,.pptx"
                           required>

                    <small class="text-muted">
                        Format PDF, Word, atau PowerPoint. Maksimal 10 MB.
                    </small>
                </div>

                {{-- Tombol --}}
                <button type="submit" class="btn btn-primary">
                    Simpan Materi
                </button>

                <a href="{{ route('materi.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
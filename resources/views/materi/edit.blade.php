@extends('layouts.app')

@section('title', 'Edit Materi')

@section('content')
<div class="container-fluid">

    <h3 class="mb-4">Edit Materi Pembelajaran</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('materi.update', $materi->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>
                    <select name="mata_pelajaran_id" class="form-select" required>
                        @foreach($mataPelajaran as $mapel)
                            <option value="{{ $mapel->id }}"
                                {{ old('mata_pelajaran_id', $materi->mata_pelajaran_id) == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        @foreach($kategori as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kategori_id', $materi->kategori_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Materi</label>
                    <input type="text"
                           name="judul_materi"
                           class="form-control"
                           value="{{ old('judul_materi', $materi->judul_materi) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">File Materi Saat Ini</label>
                    @if($materi->file_materi)
                        <p>
                            <a href="{{ asset('storage/'.$materi->file_materi) }}" target="_blank">
                                Lihat File Lama
                            </a>
                        </p>
                    @else
                        <p>Belum ada file.</p>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti File Materi (Opsional)</label>
                    <input type="file"
                           name="file_materi"
                           class="form-control"
                           accept=".pdf,.doc,.docx,.ppt,.pptx">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('materi.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
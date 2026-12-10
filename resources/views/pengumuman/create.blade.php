@extends('layouts.app')

@section('title', 'Tambah Pengumuman')

@section('content')

<div class="container-fluid">
    <h2 class="fw-bold mb-2">Tambah Pengumuman</h2>
    <p class="text-muted">Buat informasi untuk siswa SIMPel.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('pengumuman.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Pengumuman</label>
                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul') }}"
                           required>
                    @error('judul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Pengumuman</label>
                    <textarea name="isi"
                              class="form-control"
                              rows="6"
                              required>{{ old('isi') }}</textarea>
                    @error('isi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Pengumuman
                </button>

                <a href="{{ route('pengumuman.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>

@endsection
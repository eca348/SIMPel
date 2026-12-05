@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
<div class="container-fluid">

    <h3 class="mb-4">Tambah Mata Pelajaran</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('mata-pelajaran.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Kode Mata Pelajaran</label>
                    <input type="text"
                           name="kode_mapel"
                           class="form-control"
                           value="{{ old('kode_mapel') }}"
                           placeholder="Contoh: MP001"
                           required>
                    @error('kode_mapel')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Mata Pelajaran</label>
                    <input type="text"
                           name="nama_mapel"
                           class="form-control"
                           value="{{ old('nama_mapel') }}"
                           placeholder="Masukkan nama mata pelajaran"
                           required>
                    @error('nama_mapel')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan deskripsi">{{ old('deskripsi') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('mata-pelajaran.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
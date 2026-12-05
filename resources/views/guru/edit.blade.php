@extends('layouts.app')

@section('title', 'Edit Data Guru')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Guru</h3>

    <form action="{{ route('guru.update', $guru->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control"
                value="{{ $guru->nip }}" required>
        </div>

        <div class="mb-3">
            <label>Nama Guru</label>
            <input type="text" name="nama" class="form-control"
                value="{{ $guru->nama }}" required>
        </div>

        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="Laki-laki" {{ $guru->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ $guru->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                value="{{ $guru->email }}">
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $guru->alamat }}</textarea>
        </div>

        <div class="mb-3">
            <label>Nomor HP</label>
            <input type="text" name="no_hp" class="form-control"
                value="{{ $guru->no_hp }}">
        </div>

        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('guru.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Tambah Pembelajaran')

@section('content')

<div class="container mt-4">

    <h3>Tambah Data Pembelajaran</h3>

    <div class="card shadow-sm mt-3">
        <div class="card-body">

            <form action="{{ route('pembelajaran.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>
                    <input type="text"
                           name="nama_pelajaran"
                           class="form-control"
                           placeholder="Masukkan mata pelajaran"
                           value="{{ old('nama_pelajaran') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Guru</label>
                    <select name="guru_id" class="form-control" required>
                        <option value="">-- Pilih Guru --</option>

                        @foreach($guru as $item)
                            <option value="{{ $item->id }}"
                                {{ old('guru_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text"
                           name="kelas"
                           class="form-control"
                           placeholder="Contoh: X IPA 1"
                           value="{{ old('kelas') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hari</label>
                    <select name="hari" class="form-control" required>
                        <option value="">-- Pilih Hari --</option>
                        <option>Senin</option>
                        <option>Selasa</option>
                        <option>Rabu</option>
                        <option>Kamis</option>
                        <option>Jumat</option>
                        <option>Sabtu</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time"
                           name="jam_mulai"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time"
                           name="jam_selesai"
                           class="form-control"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('pembelajaran.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
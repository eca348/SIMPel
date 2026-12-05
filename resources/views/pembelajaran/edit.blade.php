@extends('layouts.app')

@section('title', 'Edit Pembelajaran')

@section('content')

<div class="container mt-4">

    <h3>Edit Data Pembelajaran</h3>

    <div class="card shadow-sm mt-3">
        <div class="card-body">

            <form action="{{ route('pembelajaran.update', $pembelajaran->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>
                    <input type="text"
                           name="nama_pelajaran"
                           class="form-control"
                           value="{{ $pembelajaran->nama_pelajaran }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Guru</label>
                    <select name="guru_id" class="form-control" required>
                        @foreach($guru as $item)
                            <option value="{{ $item->id }}"
                                {{ $pembelajaran->guru_id == $item->id ? 'selected' : '' }}>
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
                           value="{{ $pembelajaran->kelas }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hari</label>
                    <select name="hari" class="form-control" required>
                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                            <option value="{{ $hari }}"
                                {{ $pembelajaran->hari == $hari ? 'selected' : '' }}>
                                {{ $hari }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time"
                           name="jam_mulai"
                           class="form-control"
                           value="{{ $pembelajaran->jam_mulai }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time"
                           name="jam_selesai"
                           class="form-control"
                           value="{{ $pembelajaran->jam_selesai }}"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Perbarui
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
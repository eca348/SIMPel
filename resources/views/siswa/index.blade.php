@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
    .siswa-title {
        font-weight: 800;
        color: #5E0B2B;
    }

    .siswa-subtitle {
        color: #8C6573;
    }

    .table-card-siswa {
        background: white;
        border: 1px solid #F7D3DF;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    .table-siswa {
        margin-bottom: 0;
    }

    .table-siswa thead th {
        background: linear-gradient(135deg, #F0406E, #C2185B);
        color: white;
        padding: 14px;
        white-space: nowrap;
    }

    .table-siswa tbody td {
        padding: 13px;
        vertical-align: middle;
    }

    .table-siswa tbody tr:hover {
        background: #FFF8FA;
    }

    .badge-kelas {
        background: #FFE3EC;
        color: #C2185B;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
    }

    .btn-tambah-siswa {
        background: #C2185B;
        color: white;
        border-radius: 9px;
        padding: 10px 16px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-tambah-siswa:hover {
        background: #5E0B2B;
        color: white;
    }

    .btn-edit-siswa {
        background: #FFE3EC;
        color: #C2185B;
        border: none;
        padding: 8px 11px;
        border-radius: 8px;
        text-decoration: none;
    }

    .btn-hapus-siswa {
        background: #FFE0E0;
        color: #C0172E;
        border: none;
        padding: 8px 11px;
        border-radius: 8px;
    }
</style>

<div class="container-fluid">

    <!-- Judul -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

        <div>
            <h2 class="siswa-title">Data Siswa</h2>
            <p class="siswa-subtitle mb-0">
                Kelola data siswa SIMPel.
            </p>
        </div>

        <a href="{{ route('siswa.create') }}"
           class="btn-tambah-siswa">
            <i class="bi bi-plus-lg"></i>
            Tambah Siswa
        </a>

    </div>

    <!-- Pesan Berhasil -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Data Siswa -->
    <div class="table-card-siswa">

        <div class="table-responsive">

            <table class="table table-siswa">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($siswa ?? [] as $s)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $s->nis }}</td>

                            <td class="fw-semibold">
                                {{ $s->nama }}
                            </td>

                            <td>
                                <span class="badge-kelas">
                                    {{ $s->kelas }}
                                </span>
                            </td>

                            <td>{{ $s->jenis_kelamin }}</td>

                            <td>{{ $s->alamat }}</td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('siswa.edit', $s->id) }}"
                                       class="btn-edit-siswa">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>

                                    <form action="{{ route('siswa.destroy', $s->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus data siswa ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-hapus-siswa">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center p-4">
                                <i class="bi bi-people fs-3 d-block mb-2"></i>
                                Belum ada data siswa.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
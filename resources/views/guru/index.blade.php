@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')

<style>
    .page-title {
        font-weight: 800;
        color: #5E0B2B;
        margin-bottom: 5px;
    }

    .page-sub {
        color: #8C6573;
    }

    .btn-add {
        background: linear-gradient(135deg, #F0406E, #C2185B);
        color: white;
        padding: 11px 18px;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
    }

    .btn-add:hover {
        color: white;
        background: #5E0B2B;
    }

    .table-card {
        background: white;
        border: 1px solid #F7D3DF;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    .table-simpel {
        margin-bottom: 0;
    }

    .table-simpel thead th {
        background: linear-gradient(135deg, #F0406E, #C2185B);
        color: white;
        padding: 14px;
        white-space: nowrap;
    }

    .table-simpel tbody td {
        padding: 13px;
        vertical-align: middle;
    }

    .table-simpel tbody tr:hover {
        background: #FFF8FA;
    }

    .btn-edit {
        background: #FFE3EC;
        color: #C2185B;
        border: none;
        padding: 8px 12px;
        border-radius: 8px;
        text-decoration: none;
    }

    .btn-hapus {
        background: #FFE0E0;
        color: #C0172E;
        border: none;
        padding: 8px 12px;
        border-radius: 8px;
    }

    .empty-state {
        text-align: center;
        padding: 30px !important;
        color: #8C6573;
    }
</style>

<div class="container-fluid">

    <!-- Judul dan tombol tambah -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

        <div>
            <h2 class="page-title">Data Guru</h2>
            <p class="page-sub mb-0">
                Kelola data guru SIMPel.
            </p>
        </div>

        <a href="{{ route('guru.create') }}" class="btn-add">
            + Tambah Guru
        </a>

    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tabel Guru -->
    <div class="table-card">

        <div class="table-responsive">

            <table class="table table-simpel">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Jenis Kelamin</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($guru ?? [] as $g)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $g->nip }}</td>

                            <td class="fw-semibold">
                                {{ $g->nama }}
                            </td>

                            <td>{{ $g->jenis_kelamin }}</td>

                            <td>{{ $g->email }}</td>

                            <td>{{ $g->alamat }}</td>

                            <td>{{ $g->no_hp }}</td>

                            <td>
                                <div class="d-flex gap-2">

                                    <!-- Edit -->
                                    <a href="{{ route('guru.edit', $g->id) }}"
                                       class="btn-edit"
                                       title="Edit">
                                        Edit
                                    </a>

                                    <!-- Hapus -->
                                    <form action="{{ route('guru.destroy', $g->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-hapus">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-state">
                                Belum ada data guru.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
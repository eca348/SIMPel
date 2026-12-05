@extends('layouts.app')

@section('title', 'Data Guru - SIMPel')

@section('content')

<style>
    .page-title { font-weight: 800; letter-spacing: -.03em; font-size: clamp(1.6rem, 4vw, 2.1rem); margin: 0; }
    .page-sub { color: #8C6573; margin: 0; }

    .btn-add {
        height: 46px;
        border: 0;
        border-radius: 12px;
        padding: 0 1.3rem;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #F0406E, #C2185B);
        box-shadow: 0 10px 20px -10px rgba(194, 24, 91, .65);
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        text-decoration: none;
        transition: transform .15s, filter .2s;
    }
    .btn-add:hover { color: #fff; filter: brightness(1.07); transform: translateY(-1px); }
    .btn-add:focus-visible { outline: 3px solid #FF8FAB; outline-offset: 2px; }

    .table-card {
        background: #fff;
        border: 1.5px solid #F7D3DF;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 18px 34px -26px rgba(194, 24, 91, .5);
    }
    .table-simpel { margin: 0; --bs-table-bg: transparent; }
    .table-simpel thead th {
        background: linear-gradient(135deg, #F0406E, #C2185B);
        color: #fff;
        font-weight: 700;
        font-size: .92rem;
        padding: .95rem 1rem;
        border: 0;
        white-space: nowrap;
    }
    .table-simpel tbody td { padding: .9rem 1rem; vertical-align: middle; border-color: #FBE3EB; }
    .table-simpel tbody tr:hover td { background: #FFF8FA; }

    .empty-state { padding: 2.5rem 1rem !important; text-align: center; color: #8C6573; }
    .empty-state i { display: block; font-size: 2rem; color: #FF8FAB; margin-bottom: .5rem; }

    .btn-act {
        width: 36px; height: 36px;
        border-radius: 10px;
        border: 0;
        display: inline-grid;
        place-items: center;
        font-size: 1rem;
        text-decoration: none;
        transition: filter .2s, transform .15s;
    }
    .btn-act:hover { filter: brightness(.95); transform: translateY(-1px); }
    .btn-act:focus-visible { outline: 3px solid #FF8FAB; outline-offset: 2px; }
    .btn-edit  { background: #FFE3EC; color: #C2185B; }
    .btn-hapus { background: #FFE0E0; color: #C0172E; }

    .alert-simpel {
        background: #FFE9EE;
        border: 1px solid #FFC2D1;
        color: #A3123F;
        border-radius: 12px;
        font-size: .92rem;
        padding: .75rem 1rem;
    }
</style>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="page-title">Data Guru</h1>
        <p class="page-sub">Kelola data guru.</p>
    </div>
    <a href="{{ route('guru.create') }}" class="btn-add">
        <i class="bi bi-plus-lg"></i> Tambah Guru
    </a>
</div>

@if (session('success'))
    <div class="alert-simpel mb-3" role="alert">
        <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
    </div>
@endif

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-simpel">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>Jenis Kelamin</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($guru ?? [] as $g)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $g->nip }}</td>
                        <td class="fw-semibold">{{ $g->nama }}</td>
                        <td>{{ $g->jenis_kelamin }}</td>
                        <td>{{ $g->email }}</td>
                        <td>{{ $g->alamat }}</td>
                        <td>{{ $g->no_hp }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('guru.edit', $g->id) }}" class="btn-act btn-edit" aria-label="Edit {{ $g->nama }}">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('guru.destroy', $g->id) }}" method="POST" class="m-0"
                                      onsubmit="return confirm('Hapus data guru ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-act btn-hapus" aria-label="Hapus {{ $g->nama }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            <i class="bi bi-person-workspace"></i>
                            Belum ada data guru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
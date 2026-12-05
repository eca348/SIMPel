@extends('layouts.app')

@section('title', 'Data Mata Pelajaran')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Mata Pelajaran</h3>

        <a href="{{ route('mata-pelajaran.create') }}" class="btn btn-primary">
            + Tambah Mata Pelajaran
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('mata-pelajaran.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari kode atau nama mata pelajaran..."
                   value="{{ request('search') }}">

            <button class="btn btn-primary" type="submit">
                Cari
            </button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Kode Mata Pelajaran</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($mataPelajaran as $index => $mapel)
                    <tr>
                        <td>{{ $mataPelajaran->firstItem() + $index }}</td>
                        <td>{{ $mapel->kode_mapel }}</td>
                        <td>{{ $mapel->nama_mapel }}</td>
                        <td>{{ $mapel->deskripsi ?? '-' }}</td>
                        <td>
                            <a href="{{ route('mata-pelajaran.edit', $mapel->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('mata-pelajaran.destroy', $mapel->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data mata pelajaran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $mataPelajaran->links() }}

        </div>
    </div>

</div>
@endsection
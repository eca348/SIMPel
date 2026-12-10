@extends('layouts.app')

@section('title', 'Laporan Per Semester')

@section('content')
<div class="container-fluid">

    <h2 class="fw-bold mb-2">Laporan Per Semester</h2>
    <p class="text-muted">Rekapitulasi materi pembelajaran SIMPel.</p>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan-semester.index') }}">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tahun Ajaran</label>
                        <input type="number" name="tahun"
                            class="form-control"
                            value="{{ $tahun }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-select">
                            <option value="ganjil" {{ $semester == 'ganjil' ? 'selected' : '' }}>
                                Ganjil
                            </option>
                            <option value="genap" {{ $semester == 'genap' ? 'selected' : '' }}>
                                Genap
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <button class="btn btn-primary w-100">
                            Tampilkan Laporan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3">
                <h6>Total Materi</h6>
                <h2>{{ $jumlahMateri }}</h2>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3">
                <h6>Total Mata Pelajaran</h6>
                <h2>{{ $jumlahMapel }}</h2>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3">
                <h6>Total Pengunggah</h6>
                <h2>{{ $jumlahGuru }}</h2>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">
                Detail Materi Semester {{ ucfirst($semester) }} {{ $tahun }}
            </h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Materi</th>
                            <th>Mata Pelajaran</th>
                            <th>Kategori</th>
                            <th>Pengunggah</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->judul_materi }}</td>
                            <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada materi pada semester ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
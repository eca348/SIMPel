@extends('layouts.app')

@section('title', 'Data Materi Pembelajaran')

@section('content')
<div class="container-fluid">

    <h3>Data Materi Pembelajaran</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="mb-3">

        <a href="{{ route('materi.create') }}"
           class="btn btn-primary">
            + Tambah Materi
        </a>

        <a href="{{ route('materi.laporanPDF') }}"
           class="btn btn-danger"
           target="_blank">
            Download Laporan PDF
        </a>

    </div>

    {{-- Pencarian dan Filter --}}
    <form action="{{ route('materi.index') }}"
          method="GET"
          class="row mb-3">

        <div class="col-md-3 mb-2">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari judul materi..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3 mb-2">
            <select name="mata_pelajaran_id"
                    class="form-control">

                <option value="">Semua Mata Pelajaran</option>

                @foreach($mataPelajaran as $mapel)
                    <option value="{{ $mapel->id }}"
                        {{ request('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                        {{ $mapel->nama_mapel }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-3 mb-2">
            <select name="kategori_id"
                    class="form-control">

                <option value="">Semua Kategori</option>

                @foreach($kategori as $kat)
                    <option value="{{ $kat->id }}"
                        {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-3 mb-2">
            <button type="submit"
                    class="btn btn-success">
                Cari / Filter
            </button>

            <a href="{{ route('materi.index') }}"
               class="btn btn-secondary">
                Reset
            </a>
        </div>

    </form>

    {{-- Tabel Materi --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Materi</th>
                    <th>Mata Pelajaran</th>
                    <th>Kategori</th>
                    <th>File Materi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($materi as $item)

                    <tr>
                        <td>
                            {{ $materi->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $item->judul_materi }}</td>

                        <td>
                            {{ $item->mataPelajaran->nama_mapel ?? '-' }}
                        </td>

                        <td>
                            {{ $item->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            @if($item->file_materi)
                                <a href="{{ asset('storage/'.$item->file_materi) }}"
                                   target="_blank"
                                   class="btn btn-info btn-sm">
                                    Lihat File
                                </a>
                            @else
                                Tidak ada file
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('materi.edit', $item->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('materi.destroy', $item->id) }}"
                                  method="POST"
                                  style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus materi ini?')">
                                    Hapus
                                </button>

                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada data materi.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $materi->links() }}
    </div>

</div>
@endsection
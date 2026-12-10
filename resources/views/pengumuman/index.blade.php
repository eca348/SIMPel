@extends('layouts.app')

@section('title', 'Pengumuman SIMPel')

@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Pengumuman</h2>
            <p class="text-muted">Informasi terbaru pembelajaran SIMPel.</p>
        </div>

        @if(in_array(auth()->user()->role, ['admin', 'guru']))
            <a href="{{ route('pengumuman.create') }}"
               class="btn btn-primary">
                + Tambah Pengumuman
            </a>
        @endif
    </div>

    @forelse($pengumumans as $pengumuman)
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body p-4">
                <h5 class="fw-bold">
                    {{ $pengumuman->judul }}
                </h5>

                <p class="text-muted small">
                    Oleh: {{ $pengumuman->user->name ?? 'Pengguna' }}
                    |
                    {{ $pengumuman->created_at->format('d-m-Y H:i') }}
                </p>

                <p style="white-space: pre-line">
                    {{ $pengumuman->isi }}
                </p>

                @if(in_array(auth()->user()->role, ['admin', 'guru']))
                    <form action="{{ route('pengumuman.destroy', $pengumuman->id) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus pengumuman ini?')">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            Belum ada pengumuman.
        </div>
    @endforelse

    {{ $pengumumans->links() }}
</div>

@endsection
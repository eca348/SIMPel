@extends('layouts.app')

@section('title', 'Tambah Data Guru - SIMPel')

@section('content')

<style>
    .form-card {
        max-width: 760px;
        margin: 0 auto;
        background: #fff;
        border: 1.5px solid #F7D3DF;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 24px 50px -30px rgba(194, 24, 91, .55);
    }
    .form-head {
        position: relative;
        overflow: hidden;
        padding: 1.4rem 1.75rem;
        color: #fff;
        background: linear-gradient(135deg, #F0406E, #C2185B 65%, #5E0B2B);
    }
    .form-head::after {
        content: "";
        position: absolute;
        width: 180px; height: 180px;
        right: -50px; top: -80px;
        border-radius: 50%;
        background: rgba(255,255,255,.14);
    }
    .form-head h1 { position: relative; z-index: 1; margin: 0; font-weight: 800; font-size: 1.4rem; letter-spacing: -.02em; }
    .form-body { padding: 1.75rem; }

    .field-label { font-weight: 600; font-size: .9rem; margin-bottom: .45rem; }

    .form-card .form-control {
        min-height: 50px;
        border-radius: 14px;
        border: 1.5px solid #F3CBD8;
        background-color: #fff;
        padding: .75rem 1rem;
        color: #3A1020;
    }
    .form-card .form-control::placeholder { color: #C9A7B4; }
    .form-card .form-control:focus {
        border-color: #F0406E;
        box-shadow: 0 0 0 .25rem rgba(240, 64, 110, .15);
    }
    .form-card .form-control.is-invalid { border-color: #D81B4A; background-image: none; }
    .invalid-feedback { color: #C0172E; font-size: .85rem; }

    .gender-group { display: flex; flex-wrap: wrap; gap: .75rem; }
    .gender-option { position: relative; margin: 0; }
    .gender-option input { position: absolute; opacity: 0; inset: 0; cursor: pointer; }
    .gender-option span {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        height: 50px;
        padding: 0 1.5rem;
        border-radius: 14px;
        border: 1.5px solid #F3CBD8;
        background: #fff;
        color: #3A1020;
        font-weight: 600;
        transition: background .2s, border-color .2s, color .2s;
    }
    .gender-option:hover span { border-color: #FF8FAB; }
    .gender-option input:checked + span {
        color: #fff;
        border-color: transparent;
        background: linear-gradient(135deg, #F0406E, #C2185B);
        box-shadow: 0 10px 20px -12px rgba(194, 24, 91, .7);
    }
    .gender-option input:focus-visible + span { outline: 3px solid #FF8FAB; outline-offset: 2px; }

    .btn-save {
        height: 50px;
        border: 0;
        border-radius: 12px;
        padding: 0 1.7rem;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #F0406E, #C2185B);
        box-shadow: 0 10px 20px -10px rgba(194, 24, 91, .65);
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        transition: transform .15s, filter .2s;
    }
    .btn-save:hover { color: #fff; filter: brightness(1.07); transform: translateY(-1px); }
    .btn-save:focus-visible { outline: 3px solid #FF8FAB; outline-offset: 2px; }

    .btn-cancel {
        height: 50px;
        border-radius: 12px;
        padding: 0 1.5rem;
        font-weight: 700;
        color: #C2185B;
        background: #FFE3EC;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        transition: filter .2s;
    }
    .btn-cancel:hover { color: #5E0B2B; filter: brightness(.97); }
    .btn-cancel:focus-visible { outline: 3px solid #FF8FAB; outline-offset: 2px; }

    @media (max-width: 575.98px) {
        .form-body { padding: 1.35rem; }
        .btn-save, .btn-cancel { flex: 1; justify-content: center; }
    }
</style>

<div class="form-card">

    <div class="form-head">
        <h1>Tambah Data Guru</h1>
    </div>

    <div class="form-body">
        <form action="{{ route('guru.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nip" class="field-label">NIP</label>
                <input type="text" id="nip" name="nip"
                       class="form-control @error('nip') is-invalid @enderror"
                       value="{{ old('nip') }}" placeholder="Masukkan NIP" required>
                @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="nama" class="field-label">Nama Guru</label>
                <input type="text" id="nama" name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <div class="field-label">Jenis Kelamin</div>
                <div class="gender-group" role="radiogroup" aria-label="Jenis Kelamin">
                    <label class="gender-option">
                        <input type="radio" name="jenis_kelamin" value="Laki-laki"
                               {{ old('jenis_kelamin') == 'Laki-laki' ? 'checked' : '' }} required>
                        <span><i class="bi bi-gender-male"></i> Laki-laki</span>
                    </label>
                    <label class="gender-option">
                        <input type="radio" name="jenis_kelamin" value="Perempuan"
                               {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }}>
                        <span><i class="bi bi-gender-female"></i> Perempuan</span>
                    </label>
                </div>
                @error('jenis_kelamin') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="field-label">Email</label>
                <input type="email" id="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="contoh@email.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="field-label">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3"
                          class="form-control @error('alamat') is-invalid @enderror"
                          placeholder="Masukkan alamat">{{ old('alamat') }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="no_hp" class="field-label">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp"
                       class="form-control @error('no_hp') is-invalid @enderror"
                       value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn-save">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>
                <a href="{{ route('guru.index') }}" class="btn-cancel">Kembali</a>
            </div>
        </form>
    </div>

</div>

@endsection
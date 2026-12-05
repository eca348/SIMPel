<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - SIMPel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --wine:  #5E0B2B;
            --berry: #C2185B;
            --rose:  #F0406E;
            --pink:  #FF8FAB;
            --blush: #FFE3EC;
            --paper: #FFF8FA;
            --ink:   #3A1020;
            --muted: #8C6573;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            color: var(--ink);
            background: var(--paper);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ---------- Navbar ---------- */
        .navbar-simpel {
            background: linear-gradient(135deg, var(--rose), var(--berry) 60%, var(--wine));
            box-shadow: 0 8px 24px -12px rgba(150, 20, 70, .6);
            padding: .8rem 0;
        }
        .navbar-simpel .navbar-brand {
            color: #fff;
            font-weight: 800;
            letter-spacing: -.02em;
            font-size: 1.35rem;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .brand-mark {
            width: 38px; height: 38px;
            border-radius: 12px;
            background: rgba(255,255,255,.2);
            border: 1px solid rgba(255,255,255,.35);
            display: grid;
            place-items: center;
            font-size: 1.1rem;
        }
        .nav-link-simpel {
            color: rgba(255,255,255,.9);
            text-decoration: none;
            font-weight: 600;
            font-size: .92rem;
            padding: .4rem .8rem;
            border-radius: 10px;
        }
        .nav-link-simpel:hover { background: rgba(255,255,255,.18); color: #fff; }
        .btn-logout {
            border: 1.5px solid rgba(255,255,255,.6);
            color: #fff;
            border-radius: 10px;
            font-weight: 600;
            font-size: .9rem;
            padding: .4rem .9rem;
            background: transparent;
            transition: background .2s, color .2s;
        }
        .btn-logout:hover { background: #fff; color: var(--berry); }

        /* ---------- Kartu form ---------- */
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
            background: linear-gradient(135deg, var(--rose), var(--berry) 65%, var(--wine));
        }
        .form-head::after {
            content: "";
            position: absolute;
            width: 180px; height: 180px;
            right: -50px; top: -80px;
            border-radius: 50%;
            background: rgba(255,255,255,.14);
        }
        .form-head h1 {
            position: relative;
            z-index: 1;
            margin: 0;
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: -.02em;
        }
        .form-body { padding: 1.75rem; }

        .field-label {
            font-weight: 600;
            font-size: .9rem;
            margin-bottom: .45rem;
        }

        .form-control, .form-select {
            border-radius: 14px;
            border: 1.5px solid #F3CBD8;
            background-color: #fff;
            padding: .75rem 1rem;
            color: var(--ink);
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control { min-height: 50px; }
        .form-select  { min-height: 50px; }
        .form-control::placeholder { color: #C9A7B4; }
        .form-control:focus, .form-select:focus {
            border-color: var(--rose);
            box-shadow: 0 0 0 .25rem rgba(240, 64, 110, .15);
        }
        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #D81B4A;
            background-image: none;
        }
        .form-control.is-invalid:focus, .form-select.is-invalid:focus {
            box-shadow: 0 0 0 .25rem rgba(216, 27, 74, .15);
        }
        .invalid-feedback { color: #C0172E; font-size: .85rem; }

        /* ---------- Hilangkan warna biru bawaan browser ---------- */
        ::selection { background: var(--pink); color: #fff; }
        input, textarea { accent-color: var(--berry); caret-color: var(--berry); }

        /* Autofill Chrome (latar biru muda) */
        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:active {
            -webkit-text-fill-color: var(--ink);
            -webkit-box-shadow: 0 0 0 1000px #fff inset;
            box-shadow: 0 0 0 1000px #fff inset;
            transition: background-color 9999s ease-out 0s;
        }
        .form-control:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--ink);
            -webkit-box-shadow: 0 0 0 1000px #fff inset, 0 0 0 .25rem rgba(240, 64, 110, .15);
            box-shadow: 0 0 0 1000px #fff inset, 0 0 0 .25rem rgba(240, 64, 110, .15);
        }

        /* Pilihan jenis kelamin (pengganti dropdown bawaan yang biru) */
        .gender-group { display: flex; flex-wrap: wrap; gap: .75rem; }
        .gender-option { position: relative; margin: 0; }
        .gender-option input {
            position: absolute;
            opacity: 0;
            inset: 0;
            cursor: pointer;
        }
        .gender-option span {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            height: 50px;
            padding: 0 1.5rem;
            border-radius: 14px;
            border: 1.5px solid #F3CBD8;
            background: #fff;
            color: var(--ink);
            font-weight: 600;
            transition: background .2s, border-color .2s, color .2s;
        }
        .gender-option:hover span { border-color: var(--pink); }
        .gender-option input:checked + span {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--rose), var(--berry));
            box-shadow: 0 10px 20px -12px rgba(194, 24, 91, .7);
        }
        .gender-option input:focus-visible + span {
            outline: 3px solid var(--pink);
            outline-offset: 2px;
        }

        /* ---------- Tombol ---------- */
        .btn-save {
            height: 50px;
            border: 0;
            border-radius: 12px;
            padding: 0 1.7rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--rose), var(--berry));
            box-shadow: 0 10px 20px -10px rgba(194, 24, 91, .65);
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            transition: transform .15s, filter .2s;
        }
        .btn-save:hover { color: #fff; filter: brightness(1.07); transform: translateY(-1px); }
        .btn-save:focus-visible { outline: 3px solid var(--pink); outline-offset: 2px; }

        .btn-cancel {
            height: 50px;
            border-radius: 12px;
            padding: 0 1.5rem;
            font-weight: 700;
            color: var(--berry);
            background: var(--blush);
            border: 0;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: filter .2s;
        }
        .btn-cancel:hover { color: var(--wine); filter: brightness(.97); }
        .btn-cancel:focus-visible { outline: 3px solid var(--pink); outline-offset: 2px; }

        footer {
            margin-top: auto;
            padding: 1.5rem 0;
            text-align: center;
            font-size: .85rem;
            color: var(--muted);
        }

        @media (max-width: 575.98px) {
            .form-body { padding: 1.35rem; }
            .form-head { padding: 1.2rem 1.35rem; }
            .btn-save, .btn-cancel { flex: 1; justify-content: center; }
        }
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
</head>
<body>

{{-- Navbar --}}
<nav class="navbar-simpel">
    <div class="container d-flex align-items-center justify-content-between">
        <a class="navbar-brand text-decoration-none" href="/dashboard">
            <span class="brand-mark"><i class="bi bi-heart-fill"></i></span>
            SIMPel
        </a>

        <div class="d-flex align-items-center gap-2">
            <a href="/dashboard" class="nav-link-simpel d-none d-sm-inline">
                <i class="bi bi-grid-fill me-1"></i>Dashboard
            </a>
            <form action="/logout" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right me-1"></i>Keluar
                </button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-4 py-md-5">
    <div class="form-card">

        <div class="form-head">
            <h1>Tambah Data Siswa</h1>
        </div>

        <div class="form-body">
            <form action="/siswa" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nis" class="field-label">NIS</label>
                    <input type="text" id="nis" name="nis"
                           class="form-control @error('nis') is-invalid @enderror"
                           value="{{ old('nis') }}" placeholder="Masukkan NIS" required>
                    @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="nama" class="field-label">Nama Siswa</label>
                    <input type="text" id="nama" name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="kelas" class="field-label">Kelas</label>
                    <input type="text" id="kelas" name="kelas"
                           class="form-control @error('kelas') is-invalid @enderror"
                           value="{{ old('kelas') }}" placeholder="Contoh: X IPA 1" required>
                    @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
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

                <div class="mb-4">
                    <label for="alamat" class="field-label">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3"
                              class="form-control @error('alamat') is-invalid @enderror"
                              placeholder="Masukkan alamat" required>{{ old('alamat') }}</textarea>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-lg"></i> Simpan
                    </button>
                    <a href="/siswa" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>

    </div>
</main>

<footer>&copy; {{ date('Y') }} SIMPel</footer>

</body>
</html>
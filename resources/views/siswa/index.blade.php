<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SIMPel</title>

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

        /* ---------- Judul halaman ---------- */
        .page-title {
            font-weight: 800;
            letter-spacing: -.03em;
            font-size: clamp(1.6rem, 4vw, 2.1rem);
            margin: 0;
        }
        .page-sub { color: var(--muted); margin: 0; }

        .btn-add {
            height: 46px;
            border: 0;
            border-radius: 12px;
            padding: 0 1.3rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--rose), var(--berry));
            box-shadow: 0 10px 20px -10px rgba(194, 24, 91, .65);
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            text-decoration: none;
            transition: transform .15s, filter .2s;
        }
        .btn-add:hover { color: #fff; filter: brightness(1.07); transform: translateY(-1px); }
        .btn-add:focus-visible { outline: 3px solid var(--pink); outline-offset: 2px; }

        /* ---------- Tabel ---------- */
        .table-card {
            background: #fff;
            border: 1.5px solid #F7D3DF;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 34px -26px rgba(194, 24, 91, .5);
        }
        .table-simpel {
            margin: 0;
            --bs-table-bg: transparent;
        }
        .table-simpel thead th {
            background: linear-gradient(135deg, var(--rose), var(--berry));
            color: #fff;
            font-weight: 700;
            font-size: .92rem;
            padding: .95rem 1rem;
            border: 0;
            white-space: nowrap;
        }
        .table-simpel tbody td {
            padding: .9rem 1rem;
            vertical-align: middle;
            border-color: #FBE3EB;
        }
        .table-simpel tbody tr:hover td { background: var(--paper); }

        .badge-kelas {
            display: inline-block;
            background: var(--blush);
            color: var(--berry);
            font-weight: 700;
            font-size: .85rem;
            padding: .25rem .7rem;
            border-radius: 999px;
        }

        .empty-state {
            padding: 2.5rem 1rem !important;
            text-align: center;
            color: var(--muted);
        }
        .empty-state i {
            display: block;
            font-size: 2rem;
            color: var(--pink);
            margin-bottom: .5rem;
        }

        /* ---------- Tombol aksi ---------- */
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
        .btn-act:focus-visible { outline: 3px solid var(--pink); outline-offset: 2px; }
        .btn-edit  { background: var(--blush); color: var(--berry); }
        .btn-hapus { background: #FFE0E0; color: #C0172E; }

        .alert-simpel {
            background: #FFE9EE;
            border: 1px solid #FFC2D1;
            color: #A3123F;
            border-radius: 12px;
            font-size: .92rem;
            padding: .75rem 1rem;
        }

        footer {
            margin-top: auto;
            padding: 1.5rem 0;
            text-align: center;
            font-size: .85rem;
            color: var(--muted);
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

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="page-title">Data Siswa</h1>
            <p class="page-sub">Kelola data siswa.</p>
        </div>
        <a href="/siswa/create" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Siswa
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
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa ?? [] as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s->nis }}</td>
                            <td class="fw-semibold">{{ $s->nama }}</td>
                            <td><span class="badge-kelas">{{ $s->kelas }}</span></td>
                            <td>{{ $s->jenis_kelamin }}</td>
                            <td>{{ $s->alamat }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="/siswa/{{ $s->id }}/edit" class="btn-act btn-edit" aria-label="Edit {{ $s->nama }}">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="/siswa/{{ $s->id }}" method="POST" class="m-0"
                                          onsubmit="return confirm('Hapus data siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-act btn-hapus" aria-label="Hapus {{ $s->nama }}">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="bi bi-people"></i>
                                Belum ada data siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</main>

<footer>&copy; {{ date('Y') }} SIMPel</footer>

</body>
</html>
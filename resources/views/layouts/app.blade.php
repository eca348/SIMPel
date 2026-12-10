<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - SIMPel</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f8f1f4;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, #e73575, #8e174d);
        }

        .sidebar {
            background: #fff0f5;
            min-height: calc(100vh - 56px);
            padding: 20px 15px;
            border-right: 1px solid #f3c5d6;
        }

        .sidebar a {
            display: block;
            padding: 11px 14px;
            margin-bottom: 7px;
            text-decoration: none;
            color: #8e174d;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #fce4ec;
        }

        .sidebar-title {
            color: #8e174d;
        }

        .content {
            padding: 25px;
        }

        .btn-primary {
            background: #e73575 !important;
            border-color: #e73575 !important;
        }

        .btn-primary:hover {
            background: #c2185b !important;
            border-color: #c2185b !important;
        }

        .btn-warning {
            background: #f8bbd0 !important;
            border-color: #f8bbd0 !important;
            color: #8e174d !important;
        }

        .btn-danger {
            background: #8e174d !important;
            border-color: #8e174d !important;
        }

        .table thead th {
            background: #f8d5e2 !important;
            color: #8e174d !important;
            border-color: #edbfd0 !important;
        }

        /* --- TAMBAHAN CSS UNTUK RESPONSIVE --- */
        @media (max-width: 767.98px) {
            .sidebar {
                min-height: auto; /* Di HP, tinggi sidebar menyesuaikan konten */
                border-right: none;
                border-bottom: 1px solid #f3c5d6;
                margin-bottom: 20px;
            }
            .content {
                padding: 15px; /* Padding lebih kecil di HP */
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark">
        <div class="container-fluid">

            @auth
                @php
                    $role = auth()->user()->role;

                    $dashboardRoute = [
                        'admin' => 'dashboard',
                        'guru' => 'guru.dashboard',
                        'kurikulum' => 'kurikulum.dashboard',
                        'siswa' => 'siswa.dashboard',
                    ][$role] ?? 'login';
                @endphp
            @else
                @php
                    $dashboardRoute = 'login';
                @endphp
            @endauth

            <a class="navbar-brand fw-bold"
               href="{{ route($dashboardRoute) }}">
                SIMPel
            </a>

            @auth
                <div class="d-flex align-items-center gap-3 ms-auto">
                    <span class="text-white d-none d-sm-inline">
                        {{ auth()->user()->name }}
                        ({{ ucfirst(auth()->user()->role) }})
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth

        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <!-- SIDEBAR (RESPONSIVE) -->
            <!-- col-12 untuk HP, col-md-2 untuk Laptop -->
            <div class="col-12 col-md-2 sidebar">

                <h6 class="fw-bold mb-3 sidebar-title">
                    MENU UTAMA
                </h6>

                @auth

                    {{-- MENU ADMIN --}}
                    @if($role === 'admin')

                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <a href="{{ route('users.index') }}">Manajemen Akun</a>
                        <a href="{{ route('siswa.index') }}">Data Siswa</a>
                        <a href="{{ route('guru.index') }}">Data Guru</a>
                        <a href="{{ route('pembelajaran.index') }}">Data Pembelajaran</a>
                        <a href="{{ route('mata-pelajaran.index') }}">Mata Pelajaran</a>
                        <a href="{{ route('kategori.index') }}">Kategori</a>
                        <a href="{{ route('materi.index') }}">Materi Pembelajaran</a>
                        <a href="{{ route('pengumuman.index') }}">Pengumuman</a>
                        <a href="{{ route('laporan-semester.index') }}">Laporan Per Semester</a>

                    @endif

                    {{-- MENU GURU --}}
                    @if($role === 'guru')

                        <a href="{{ route('guru.dashboard') }}">Dashboard Guru</a>
                        <a href="{{ route('materi.index') }}">Materi Pembelajaran</a>
                        <a href="{{ route('materi.create') }}">Tambah Materi</a>
                        <a href="{{ route('pengumuman.index') }}">Pengumuman</a>

                    @endif

                    {{-- MENU KURIKULUM --}}
                    @if($role === 'kurikulum')

                        <a href="{{ route('kurikulum.dashboard') }}">Dashboard Kurikulum</a>
                        <a href="{{ route('mata-pelajaran.index') }}">Mata Pelajaran</a>
                        <a href="{{ route('kategori.index') }}">Kategori</a>
                        <a href="{{ route('materi.index') }}">Pantau Materi</a>
                        <a href="{{ route('materi.laporanPDF') }}">Laporan Materi PDF</a>
                        <a href="{{ route('pengumuman.index') }}">Pengumuman</a>
                        <a href="{{ route('laporan-semester.index') }}">Laporan Per Semester</a>

                    @endif

                    {{-- MENU SISWA --}}
                    @if($role === 'siswa')

                        <a href="{{ route('siswa.dashboard') }}">Dashboard Siswa</a>
                        <a href="{{ route('materi.index') }}">Lihat Materi</a>
                        <a href="{{ route('pengumuman.index') }}">Pengumuman</a>

                    @endif

                @endauth

            </div>

            <!-- KONTEN (RESPONSIVE) -->
            <!-- col-12 untuk HP, col-md-10 untuk Laptop -->
            <div class="col-12 col-md-10 content">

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

                @yield('content')

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
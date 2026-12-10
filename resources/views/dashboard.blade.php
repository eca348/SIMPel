@extends('layouts.app')

@section('title', 'Dashboard SIMPel')

@section('content')

<style>
    .welcome-box {
        background: linear-gradient(135deg, #70243f, #56316f);
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .welcome-box h2 {
        font-weight: bold;
    }

    .dashboard-card {
        border: none;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        height: 100%;
        transition: 0.3s;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
    }

    .card-icon {
        font-size: 35px;
        margin-bottom: 15px;
    }

    .dashboard-card h2 {
        font-size: 35px;
        font-weight: bold;
        margin-top: 10px;
    }

    .card-siswa {
        border-left: 5px solid #0d6efd;
    }

    .card-guru {
        border-left: 5px solid #198754;
    }

    .card-pembelajaran {
        border-left: 5px solid #ffc107;
    }

    .dashboard-card a {
        text-decoration: none;
    }
</style>

<div class="container-fluid">

    <!-- Sambutan -->
    <div class="welcome-box">
        <h2>Selamat Datang di SIMPel!</h2>

        <p class="mb-0">
            Sistem Informasi Manajemen Pembelajaran
        </p>

        <p class="mt-2">
            Kelola data siswa, guru, dan pembelajaran
            dengan mudah melalui satu sistem.
        </p>
    </div>

    <!-- Statistik Dashboard -->
    <div class="row g-4">

        <!-- Data Siswa -->
        <div class="col-md-4">
            <div class="dashboard-card card-siswa bg-white">

                <div class="card-icon">👨‍🎓</div>

                <h5>Data Siswa</h5>

                <h2>{{ $jumlahSiswa ?? 0 }}</h2>

                <p class="text-muted">
                    Jumlah seluruh siswa
                </p>

                <a href="{{ route('siswa.index') }}"
                   class="btn btn-primary">
                    Lihat Data Siswa
                </a>

            </div>
        </div>

        <!-- Data Guru -->
        <div class="col-md-4">
            <div class="dashboard-card card-guru bg-white">

                <div class="card-icon">👨‍🏫</div>

                <h5>Data Guru</h5>

                <h2>{{ $jumlahGuru ?? 0 }}</h2>

                <p class="text-muted">
                    Jumlah seluruh guru
                </p>

                <a href="{{ route('guru.index') }}"
                   class="btn btn-success">
                    Lihat Data Guru
                </a>

            </div>
        </div>

        <!-- Data Pembelajaran -->
        <div class="col-md-4">
            <div class="dashboard-card card-pembelajaran bg-white">

                <div class="card-icon">📚</div>

                <h5>Data Pembelajaran</h5>

                <h2>{{ $jumlahPembelajaran ?? 0 }}</h2>

                <p class="text-muted">
                    Jumlah seluruh pembelajaran
                </p>

                <a href="{{ route('pembelajaran.index') }}"
                   class="btn btn-warning">
                    Lihat Pembelajaran
                </a>

            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="text-center mt-5 text-muted">
        <p>
            © 2026 SIMPel - Sistem Informasi Manajemen Pembelajaran
        </p>
    </div>

</div>

@endsection

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Materi SIMPel</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #eeeeee;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA MATERI PEMBELAJARAN</h2>
    <p>Sistem Informasi Pengelolaan Materi Pembelajaran (SIMPel)</p>

    <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Materi</th>
                <th>Mata Pelajaran</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($materi as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->judul_materi }}</td>
                    <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->deskripsi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
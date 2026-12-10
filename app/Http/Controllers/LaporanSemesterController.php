<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanSemesterController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->tahun ?? date('Y');
        $semester = $request->semester ?? 'ganjil';

        if ($semester == 'ganjil') {
            $mulai = Carbon::create($tahun, 7, 1)->startOfDay();
            $selesai = Carbon::create($tahun, 12, 31)->endOfDay();
        } else {
            $mulai = Carbon::create($tahun + 1, 1, 1)->startOfDay();
            $selesai = Carbon::create($tahun + 1, 6, 30)->endOfDay();
        }

        $materi = Materi::with([
            'user',
            'mataPelajaran',
            'kategori'
        ])
        ->whereBetween('created_at', [$mulai, $selesai])
        ->latest()
        ->get();

        $jumlahMateri = $materi->count();
        $jumlahMapel = $materi->pluck('mata_pelajaran_id')->unique()->count();
        $jumlahGuru = $materi->pluck('user_id')->unique()->count();

        return view('laporan-semester.index', compact(
            'materi',
            'tahun',
            'semester',
            'jumlahMateri',
            'jumlahMapel',
            'jumlahGuru'
        ));
    }
}
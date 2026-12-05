<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\Pdf;

class MateriController extends Controller
{
    // Menampilkan data materi
    public function index(Request $request)
    {
        $query = Materi::with([
            'user',
            'mataPelajaran',
            'kategori'
        ]);

        if ($request->filled('search')) {
            $query->where('judul_materi', 'like',
                '%' . $request->search . '%');
        }

        if ($request->filled('mata_pelajaran_id')) {
            $query->where(
                'mata_pelajaran_id',
                $request->mata_pelajaran_id
            );
        }

        if ($request->filled('kategori_id')) {
            $query->where(
                'kategori_id',
                $request->kategori_id
            );
        }

        $materi = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $mataPelajaran = MataPelajaran::all();
        $kategori = Kategori::all();

        return view('materi.index', compact(
            'materi',
            'mataPelajaran',
            'kategori'
        ));
    }

    // Form tambah materi
    public function create()
    {
        $mataPelajaran = MataPelajaran::all();
        $kategori = Kategori::all();

        return view('materi.create', compact(
            'mataPelajaran',
            'kategori'
        ));
    }

    // Menyimpan materi
    public function store(Request $request)
    {
        $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kategori_id' => 'required|exists:kategori,id',
            'judul_materi' => 'required|max:255',
            'deskripsi' => 'nullable',
            'file_materi' => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ]);

        $file = $request->file('file_materi')
            ->store('materi', 'public');

        Materi::create([
            'user_id' => auth()->id(),
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'kategori_id' => $request->kategori_id,
            'judul_materi' => $request->judul_materi,
            'deskripsi' => $request->deskripsi,
            'file_materi' => $file,
        ]);

        return redirect()->route('materi.index')
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    // Form edit materi
    public function edit(Materi $materi)
    {
        $mataPelajaran = MataPelajaran::all();
        $kategori = Kategori::all();

        return view('materi.edit', compact(
            'materi',
            'mataPelajaran',
            'kategori'
        ));
    }

    // Memperbarui materi
    public function update(Request $request, Materi $materi)
    {
        $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kategori_id' => 'required|exists:kategori,id',
            'judul_materi' => 'required|max:255',
            'deskripsi' => 'nullable',
            'file_materi' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ]);

        if ($request->hasFile('file_materi')) {
            if ($materi->file_materi) {
                Storage::disk('public')->delete($materi->file_materi);
            }

            $file = $request->file('file_materi')
                ->store('materi', 'public');

            $materi->file_materi = $file;
        }

        $materi->mata_pelajaran_id = $request->mata_pelajaran_id;
        $materi->kategori_id = $request->kategori_id;
        $materi->judul_materi = $request->judul_materi;
        $materi->deskripsi = $request->deskripsi;

        $materi->save();

        return redirect()->route('materi.index')
            ->with('success', 'Materi berhasil diperbarui.');
    }

    // Menghapus materi
    public function destroy(Materi $materi)
    {
        if ($materi->file_materi) {
            Storage::disk('public')->delete($materi->file_materi);
        }

        $materi->delete();

        return redirect()->route('materi.index')
            ->with('success', 'Materi berhasil dihapus.');
    }

    // Mengunduh laporan PDF
    public function laporanPDF()
    {
        $materi = Materi::with([
            'mataPelajaran',
            'kategori'
        ])->get();

        $pdf = Pdf::loadView(
            'laporan.materi',
            compact('materi')
        );

        return $pdf->download('laporan-materi-simpel.pdf');
    }
}
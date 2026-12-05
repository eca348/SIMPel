<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\MataPelajaran;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::with('mataPelajaran')
            ->latest()
            ->paginate(10);

        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        $mataPelajaran = MataPelajaran::all();

        return view('kategori.create', compact('mataPelajaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:255',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'deskripsi' => 'nullable',
        ]);

        Kategori::create($request->only([
            'nama_kategori',
            'mata_pelajaran_id',
            'deskripsi',
        ]));

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        $mataPelajaran = MataPelajaran::all();

        return view('kategori.edit', compact(
            'kategori',
            'mataPelajaran'
        ));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|max:255',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'deskripsi' => 'nullable',
        ]);

        $kategori->update($request->only([
            'nama_kategori',
            'mata_pelajaran_id',
            'deskripsi',
        ]));

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataPelajaran;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = MataPelajaran::query();

        if ($request->filled('search')) {
            $query->where('nama_mapel', 'like',
                '%' . $request->search . '%')
                ->orWhere('kode_mapel', 'like',
                '%' . $request->search . '%');
        }

        $mataPelajaran = $query->latest()->paginate(10)
            ->withQueryString();

        return view('mata_pelajaran.index',
            compact('mataPelajaran'));
    }

    public function create()
    {
        return view('mata_pelajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajaran,kode_mapel',
            'nama_mapel' => 'required|max:255',
            'deskripsi' => 'nullable',
        ]);

        MataPelajaran::create($request->only([
            'kode_mapel',
            'nama_mapel',
            'deskripsi',
        ]));

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mataPelajaran)
    {
        return view('mata_pelajaran.edit',
            compact('mataPelajaran'));
    }

    public function update(Request $request,
        MataPelajaran $mataPelajaran)
    {
        $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajaran,kode_mapel,' . $mataPelajaran->id,
            'nama_mapel' => 'required|max:255',
            'deskripsi' => 'nullable',
        ]);

        $mataPelajaran->update($request->only([
            'kode_mapel',
            'nama_mapel',
            'deskripsi',
        ]));

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->delete();

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
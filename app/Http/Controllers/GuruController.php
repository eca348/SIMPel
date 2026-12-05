<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    // Menampilkan data guru
    public function index()
    {
        $guru = Guru::latest()->get();

        return view('guru.index', compact('guru'));
    }

    // Form tambah guru
    public function create()
    {
        return view('guru.create');
    }

    // Menyimpan data guru
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:guru,nip',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'email' => 'nullable|email',
            'alamat' => 'nullable',
            'no_hp' => 'nullable'
        ]);

        Guru::create($request->all());

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    // Form edit guru
    public function edit($id)
    {
        $guru = Guru::findOrFail($id);

        return view('guru.edit', compact('guru'));
    }

    // Memperbarui data guru
    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nip' => 'required|unique:guru,nip,' . $id,
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'email' => 'nullable|email',
            'alamat' => 'nullable',
            'no_hp' => 'nullable'
        ]);

        $guru->update($request->all());

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    // Menghapus data guru
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);

        $guru->delete();

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}
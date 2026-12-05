<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelajaran;
use App\Models\Guru;

class PembelajaranController extends Controller
{
    public function index()
    {
        $pembelajaran = Pembelajaran::with('guru')->latest()->get();

        return view('pembelajaran.index', compact('pembelajaran'));
    }

    public function create()
    {
        $guru = Guru::all();

        return view('pembelajaran.create', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelajaran' => 'required',
            'guru_id' => 'required|exists:guru,id',
            'kelas' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        Pembelajaran::create($request->all());

        return redirect()->route('pembelajaran.index')
            ->with('success', 'Data pembelajaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pembelajaran = Pembelajaran::findOrFail($id);
        $guru = Guru::all();

        return view('pembelajaran.edit', compact('pembelajaran', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $pembelajaran = Pembelajaran::findOrFail($id);

        $request->validate([
            'nama_pelajaran' => 'required',
            'guru_id' => 'required|exists:guru,id',
            'kelas' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        $pembelajaran->update($request->all());

        return redirect()->route('pembelajaran.index')
            ->with('success', 'Data pembelajaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pembelajaran = Pembelajaran::findOrFail($id);
        $pembelajaran->delete();

        return redirect()->route('pembelajaran.index')
            ->with('success', 'Data pembelajaran berhasil dihapus.');
    }
}
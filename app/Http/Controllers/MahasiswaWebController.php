<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaWebController extends Controller
{
    public function index(Request $request)
    {
        $query = Mahasiswa::query();
        $nama = $request->get('nama', '');
        $nim = $request->get('nim', '');

        if ($nama) {
            $query->where('nama', 'like', '%' . $nama . '%');
        }

        if ($nim) {
            $query->where('nim', 'like', '%' . $nim . '%');
        }

        $mahasiswas = $query->get();
        return view('mahasiswa.index', compact('mahasiswas', 'nama', 'nim'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas',
            'nama' => 'required',
            'email' => 'required|email',
        ]);

        Mahasiswa::create($validated);
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambah');
    }

    public function show($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        
        $validated = $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
        ]);

        $mahasiswa->update($validated);
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy($nim)
    {
        Mahasiswa::findOrFail($nim)->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus');
    }
}
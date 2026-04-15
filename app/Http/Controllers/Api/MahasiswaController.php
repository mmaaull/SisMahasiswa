<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // GET /api/mahasiswa?nama=xxx — Tampilkan semua, bisa filter by nama
    public function index(Request $request)
    {
        $query = Mahasiswa::query();

        if ($request->has('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        $mahasiswa = $query->get();

        return response()->json([
            'success' => true,
            'data'    => $mahasiswa,
        ]);
    }

    // POST /api/mahasiswa — Tambah data mahasiswa
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'           => 'required|string|unique:mahasiswas,nim',
            'nama'          => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'required',
            'tanggal_lahir' => 'required|date',
            'program_studi' => 'required|string',
            'angkatan'      => 'required|digits:4',
            'email'         => 'required|email|unique:mahasiswas,email',
            'status'        => 'nullable|in:Aktif,Cuti,Lulus,Drop Out',
            'agama'         => 'nullable|in:Islam,Kristen Protestan,Katolik,Hindu,Buddha,Konghucu',
        ]);

        $mahasiswa = Mahasiswa::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil ditambahkan',
            'data'    => $mahasiswa,
        ], 201);
    }

    // GET /api/mahasiswa/{nim} — Tampilkan berdasarkan NIM
    public function show($nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Mahasiswa tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $mahasiswa,
        ]);
    }

    // PUT /api/mahasiswa/{nim} — Update data mahasiswa
    public function update(Request $request, $nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Mahasiswa tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'nama'          => 'sometimes|string',
            'jenis_kelamin' => 'sometimes|in:L,P',
            'alamat'        => 'sometimes',
            'tanggal_lahir' => 'sometimes|date',
            'program_studi' => 'sometimes|string',
            'angkatan'      => 'sometimes|digits:4',
            'email'         => 'sometimes|email|unique:mahasiswas,email,' . $mahasiswa->id,
            'status'        => 'nullable|in:Aktif,Cuti,Lulus,Drop Out',
            'agama'         => 'nullable|in:Islam,Kristen Protestan,Katolik,Hindu,Buddha,Konghucu',
        ]);

        $mahasiswa->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil diupdate',
            'data'    => $mahasiswa,
        ]);
    }

    // DELETE /api/mahasiswa/{nim} — Hapus berdasarkan NIM
    public function destroy($nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Mahasiswa tidak ditemukan',
            ], 404);
        }

        $mahasiswa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil dihapus',
        ]);
    }
}
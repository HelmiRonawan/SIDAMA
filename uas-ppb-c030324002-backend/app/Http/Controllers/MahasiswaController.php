<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Tampilkan daftar semua data mahasiswa.
     */
    public function index(Request $request)
    {
        $query = Mahasiswa::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        $mahasiswas = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Tampilkan form tambah data.
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Simpan data baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'            => ['required', 'string', 'max:20', 'unique:mahasiswas,nim'],
            'nama'           => ['required', 'string', 'max:100'],
            'jenis_kelamin'  => ['required', 'in:Laki-Laki,Perempuan'],
            'tanggal_lahir'  => ['required', 'date'],
            'tempat_lahir'   => ['required', 'string', 'max:100'],
            'jurusan'        => ['required', 'string', 'max:100'],
            'tahun_masuk'    => ['required', 'integer', 'digits:4'],
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit data.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update data yang sudah ada.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim'            => ['required', 'string', 'max:20', 'unique:mahasiswas,nim,' . $mahasiswa->id],
            'nama'           => ['required', 'string', 'max:100'],
            'jenis_kelamin'  => ['required', 'in:Laki-Laki,Perempuan'],
            'tanggal_lahir'  => ['required', 'date'],
            'tempat_lahir'   => ['required', 'string', 'max:100'],
            'jurusan'        => ['required', 'string', 'max:100'],
            'tahun_masuk'    => ['required', 'integer', 'digits:4'],
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Hapus data mahasiswa.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}

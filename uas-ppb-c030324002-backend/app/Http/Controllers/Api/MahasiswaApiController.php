<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaApiController extends Controller
{
    /**
     * GET /api/mahasiswa
     * Query params: ?search=keyword&per_page=10
     */
    public function index(Request $request)
    {
        $query = Mahasiswa::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%");
            });
        }

        $perPage    = min((int) $request->get('per_page', 15), 100);
        $mahasiswas = $query->orderBy('nama')->paginate($perPage);

        return response()->json([
            'data' => $mahasiswas->items(),
            'meta' => [
                'current_page' => $mahasiswas->currentPage(),
                'last_page'    => $mahasiswas->lastPage(),
                'per_page'     => $mahasiswas->perPage(),
                'total'        => $mahasiswas->total(),
            ],
        ]);
    }


    /**
     * GET /api/mahasiswa/{id}
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return response()->json([
            'data' => $mahasiswa,
        ]);
    }

    /**
     * POST /api/mahasiswa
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

        $mahasiswa = Mahasiswa::create($validated);

        return response()->json([
            'message' => 'Data mahasiswa berhasil ditambahkan',
            'data'    => $mahasiswa,
        ], 201);
    }

    /**
     * PUT /api/mahasiswa/{id}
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

        return response()->json([
            'message' => 'Data mahasiswa berhasil diperbarui',
            'data'    => $mahasiswa,
        ]);
    }

    /**
     * DELETE /api/mahasiswa/{id}
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return response()->json([
            'message' => 'Data mahasiswa berhasil dihapus',
        ]);
    }
}

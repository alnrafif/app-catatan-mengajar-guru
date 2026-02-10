<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = MataPelajaran::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama_mapel', 'like', "%{$search}%")
                  ->orWhere('kode_mapel', 'like', "%{$search}%");
        }

        if ($request->has('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        if ($request->has('jenis')) {
            $query->where('jenis', $request->jenis);
        }
        
        $mapels = $query->orderBy('tingkat')->orderBy('nama_mapel')->paginate(15);

        $tingkats = MataPelajaran::distinct()->pluck('tingkat');
        $jenisOptions = ['wajib', 'peminatan', 'lintas_minat'];
        
        return view('mapel.index', compact('mapels', 'tingkats', 'jenisOptions'));
    }

    public function create()
    {
        return view('mapel.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajaran|max:10',
            'nama_mapel' => 'required|max:100',
            'tingkat' => 'required|in:10,11,12,semua',
            'jurusan' => 'nullable|max:50',
            'jam_pelajaran' => 'required|integer|min:1|max:10',
            'jenis' => 'required|in:wajib,peminatan,lintas_minat',
            'kelompok' => 'nullable|max:50', // untuk bidang studi guru
        ]);

        MataPelajaran::create($validated);

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function show(MataPelajaran $mapel)
    {
        $mapel->load('jadwals.kelas', 'jadwals.guru');
        return view('mapel.show', compact('mapel'));
    }

    public function edit(MataPelajaran $mapel)
    {
        return view('mapel.edit', compact('mapel'));
    }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $validated = $request->validate([
            'nama_mapel' => 'required|max:100',
            'tingkat' => 'required|in:10,11,12,semua',
            'jurusan' => 'nullable|max:50',
            'jam_pelajaran' => 'required|integer|min:1|max:10',
            'jenis' => 'required|in:wajib,peminatan,lintas_minat',
            'kelompok' => 'nullable|max:50',
        ]);

        $mapel->update($validated);

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mapel)
    {

        if ($mapel->jadwals()->count() > 0) {
            return redirect()->route('mapel.index')
                ->with('error', 'Tidak dapat menghapus mata pelajaran yang masih digunakan di jadwal.');
        }
        
        $mapel->delete();
        
        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
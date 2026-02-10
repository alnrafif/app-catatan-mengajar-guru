<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru;
use App\Rules\UniqueWaliKelas;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelas::with('guru');
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama_kelas', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%");
        }
        
        if ($request->has('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }
        
        if ($request->has('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }
        
        $kelas = $query->orderBy('tingkat')->orderBy('nama_kelas')->paginate(10);
        
        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        $gurus = Guru::where('status', 'aktif')->get();
        return view('kelas.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|max:50',
            'tingkat' => 'required|in:10,11,12',
            'jurusan' => 'required|max:50',
            'guru_id' => 'nullable|exists:gurus,id',
            'kapasitas' => 'required|integer|min:1|max:50',
            'status' => 'required|in:aktif,non-aktif',
        ]);

        if (!empty($validated['guru_id'])) {
            $existingKelas = Kelas::where('guru_id', $validated['guru_id'])
                ->where('status', 'aktif')
                ->first();
                
            if ($existingKelas) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Guru "' . $existingKelas->guru->nama . '" sudah menjadi wali kelas ' . $existingKelas->nama_kelas . '. Satu guru hanya bisa menjadi wali kelas di satu kelas.');
            }
        }

        $validated['jumlah_siswa'] = 0;

        $tingkatRomawi = [
            '10' => 'X',
            '11' => 'XI', 
            '12' => 'XII'
        ];
        $romawi = $tingkatRomawi[$validated['tingkat']] ?? $validated['tingkat'];
        $validated['kode_kelas'] = $romawi . strtoupper(str_replace(' ', '', $validated['jurusan']));
        
        Kelas::create($validated);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function show(Kelas $kelas)
    {
        $siswas = $kelas->siswas()->paginate(20);
        $jadwals = $kelas->jadwals()->with('mataPelajaran', 'guru')->get();
        
        return view('kelas.show', compact('kelas', 'siswas', 'jadwals'));
    }

    public function edit(Kelas $kelas)
    {
        $gurus = Guru::where('status', 'aktif')->get();
        return view('kelas.edit', compact('kelas', 'gurus'));
    }

    public function update(Request $request, Kelas $kelas)
    {

        $hasStudents = $kelas->siswas()->count() > 0;
        
        $validated = $request->validate([
            'nama_kelas' => 'required|max:50',
            'tingkat' => 'required|in:10,11,12',
            'jurusan' => 'required|max:50',
            'guru_id' => 'nullable|exists:gurus,id',
            'kapasitas' => 'required|integer|min:1|max:50',
            'status' => 'required|in:aktif,non-aktif',
        ]);

        if (!empty($validated['guru_id']) && $validated['guru_id'] != $kelas->guru_id) {
            $existingKelas = Kelas::where('guru_id', $validated['guru_id'])
                ->where('status', 'aktif')
                ->where('id', '!=', $kelas->id) // Exclude current class
                ->first();
                
            if ($existingKelas) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Guru "' . $existingKelas->guru->nama . '" sudah menjadi wali kelas ' . $existingKelas->nama_kelas . '. Satu guru hanya bisa menjadi wali kelas di satu kelas.');
            }
        }

        if ($hasStudents) {
            $changes = [];
            if ($kelas->tingkat != $validated['tingkat']) $changes[] = 'tingkat';
            if ($kelas->jurusan != $validated['jurusan']) $changes[] = 'jurusan';
            
            if (!empty($changes)) {
                return redirect()->route('kelas.index')
                    ->with('error', 'Tidak dapat mengubah ' . implode(', ', $changes) . ' karena kelas sudah memiliki siswa. Buat kelas baru atau pindahkan siswa terlebih dahulu.');
            }
        }

        if ($kelas->tingkat != $validated['tingkat'] || $kelas->jurusan != $validated['jurusan']) {
            $tingkatRomawi = [
                '10' => 'X',
                '11' => 'XI', 
                '12' => 'XII'
            ];
            $romawi = $tingkatRomawi[$validated['tingkat']] ?? $validated['tingkat'];
            $validated['kode_kelas'] = $romawi . strtoupper(str_replace(' ', '', $validated['jurusan']));
        }

        $kelas->update($validated);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {

        if ($kelas->siswas()->count() > 0) {
            return redirect()->route('kelas.index')
                ->with('error', 'Tidak dapat menghapus kelas yang masih memiliki siswa. Pindahkan siswa terlebih dahulu.');
        }
        
        $kelas->delete();
        
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }

    public function exportPDF(Kelas $kelas)
    {
        $siswas = $kelas->siswas()->get();
        $jadwals = $kelas->jadwals()->with('mataPelajaran', 'guru')->get();
        
        $pdf = Pdf::loadView('exports.kelas-pdf', compact('kelas', 'siswas', 'jadwals'));
        return $pdf->download('data-kelas-' . $kelas->kode_kelas . '-' . date('Y-m-d') . '.pdf');
    }
}
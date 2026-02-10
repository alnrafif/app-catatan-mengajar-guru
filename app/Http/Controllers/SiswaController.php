<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with('kelas');

        if ($request->filled('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kelas_id') && !empty($request->kelas_id)) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        $siswas = $query->orderBy('nama')->paginate(15);
        $kelas = Kelas::where('status', 'aktif')->get();
        
        return view('siswa.index', compact('siswas', 'kelas'));
    }

    public function create()
    {
        $kelas = Kelas::where('status', 'aktif')->get();
        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:siswas|max:20',
            'nisn' => 'required|unique:siswas|max:20',
            'nama' => 'required|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|max:100',
            'alamat' => 'required',
            'telepon' => 'required|max:15',
            'email' => 'required|email|unique:siswas',
            'agama' => 'required|in:islam,kristen,katolik,hindu,buddha,konghucu',
            'kelas_id' => 'required|exists:kelas,id',
            'nama_ayah' => 'required|max:100',
            'nama_ibu' => 'required|max:100',
            'pekerjaan_ayah' => 'nullable|max:50',
            'pekerjaan_ibu' => 'nullable|max:50',
            'telepon_orangtua' => 'required|max:15',
            'status' => 'required|in:aktif,alumni,pindah,keluar',
            'foto' => 'nullable|image|max:2048',
        ]);

        $validated['tahun_masuk'] = date('Y', strtotime($validated['tanggal_lahir']));

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('siswa', 'public');
        }

        $siswa = Siswa::create($validated);

        if ($siswa->kelas) {
            $siswa->kelas->updateJumlahSiswa();
        }

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::where('status', 'aktif')->get();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nama' => 'required|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|max:100',
            'alamat' => 'required',
            'telepon' => 'required|max:15',
            'email' => 'required|email|unique:siswas,email,' . $siswa->id,
            'agama' => 'required|in:islam,kristen,katolik,hindu,buddha,konghucu',
            'kelas_id' => 'required|exists:kelas,id',
            'nama_ayah' => 'required|max:100',
            'nama_ibu' => 'required|max:100',
            'pekerjaan_ayah' => 'nullable|max:50',
            'pekerjaan_ibu' => 'nullable|max:50',
            'telepon_orangtua' => 'required|max:15',
            'status' => 'required|in:aktif,alumni,pindah,keluar',
            'foto' => 'nullable|image|max:2048',
        ]);

        $oldKelasId = $siswa->kelas_id;

        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $validated['foto'] = $request->file('foto')->store('siswa', 'public');
        }

        if ($request->has('remove_photo') && $request->remove_photo == '1') {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
                $validated['foto'] = null;
            }
        }

        $siswa->update($validated);

        if ($oldKelasId != $siswa->kelas_id) {
            $oldKelas = Kelas::find($oldKelasId);
            if ($oldKelas) {
                $oldKelas->updateJumlahSiswa();
            }
        }
        if ($siswa->kelas) {
            $siswa->kelas->updateJumlahSiswa();
        }

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }
        
        $kelas = $siswa->kelas;
        $siswa->delete();

        if ($kelas) {
            $kelas->updateJumlahSiswa();
        }
        
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function exportPDF()
    {

        return redirect()->route('siswa.index')->with('info', 'Fitur export PDF akan segera hadir.');
    }
}
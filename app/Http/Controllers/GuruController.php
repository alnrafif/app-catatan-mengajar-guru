<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GuruExport;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::query();
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('bidang_studi', 'like', "%{$search}%");
        }
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $gurus = $query->orderBy('nama')->paginate(10);
        
        return view('guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|unique:gurus|max:20',
            'nama' => 'required|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'telepon' => 'required|max:15',
            'email' => 'required|email|unique:gurus,email|unique:users,email',
            'gelar' => 'nullable|max:50',
            'bidang_studi' => 'required|max:50',
            'status' => 'required|in:aktif,non-aktif,cuti',
            'tanggal_bergabung' => 'required|date',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('guru', 'public');

            $storagePath = storage_path('app/public/' . $validated['foto']);
            $publicStoragePath = public_path('storage/' . $validated['foto']);
            if (file_exists($storagePath)) {
                copy($storagePath, $publicStoragePath);
            }
        }

        $guru = Guru::create($validated);

        $user = User::create([
            'name' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'status' => $validated['status'] === 'aktif' ? 1 : 0,
        ]);

        $guru->update(['user_id' => $user->id]);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan. Account login telah dibuat dengan password default "password123".');
    }

    public function show(Guru $guru)
    {
        $guru->load('user');
        return view('guru.show', compact('guru'));
    }

    public function edit(Guru $guru)
    {
        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'nama' => 'required|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'telepon' => 'required|max:15',
            'email' => 'required|email|unique:gurus,email,' . $guru->id,
            'gelar' => 'nullable|max:50',
            'bidang_studi' => 'required|max:50',
            'status' => 'required|in:aktif,non-aktif,cuti',
            'tanggal_bergabung' => 'required|date',
            'foto' => 'nullable|image|max:2048',
            'remove_photo' => 'nullable',
        ]);

        $oldKelasId = $guru->kelas_id;

        if ($request->hasFile('foto')) {

            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
                $publicPath = public_path('storage/' . $guru->foto);
                if (file_exists($publicPath)) {
                    unlink($publicPath);
                }
            }

            $fotoPath = $request->file('foto')->store('guru', 'public');
            $validated['foto'] = $fotoPath;

            $storagePath = storage_path('app/public/' . $fotoPath);
            $publicStoragePath = public_path('storage/' . $fotoPath);
            if (file_exists($storagePath)) {
                copy($storagePath, $publicStoragePath);
            }
        }

        if ($request->has('remove_photo') && $request->remove_photo == '1') {
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
                $publicPath = public_path('storage/' . $guru->foto);
                if (file_exists($publicPath)) {
                    unlink($publicPath);
                }
                $validated['foto'] = null;
            }
        }

        $guru->update($validated);

        if ($guru->user) {
            $guru->user->update([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'status' => $validated['status'] === 'aktif' ? 1 : 0,
            ]);
        }

        if ($oldKelasId != $guru->kelas_id) {
            $oldKelas = Kelas::find($oldKelasId);
            if ($oldKelas) {
                $oldKelas->updateJumlahSiswa();
            }
        }
        if ($guru->kelas) {
            $guru->kelas->updateJumlahSiswa();
        }

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {

        if ($guru->kelas) {
            $guru->kelas->updateJumlahSiswa();
        }
        
        if ($guru->foto) {

            Storage::disk('public')->delete($guru->foto);

            $publicPath = public_path('storage/' . $guru->foto);
            if (file_exists($publicPath)) {
                unlink($publicPath);
            }
        }

        if ($guru->user) {

            if ($guru->user->role === 'admin') {
                $adminCount = User::where('role', 'admin')->count();
                if ($adminCount <= 1) {
                    return redirect()->route('guru.index')
                        ->with('error', 'Tidak dapat menghapus guru ini. User terkait adalah satu-satunya admin di sistem.');
                }
            }
            
            $guru->user->delete();
        }
        
        $guru->delete();
        
        return redirect()->route('guru.index')->with('success', 'Data guru berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(new GuruExport, 'data-guru-' . date('Y-m-d') . '.xlsx'); 
    }

    public function exportPDF()
    {
        $gurus = Guru::all();
        $pdf = Pdf::loadView('exports.guru-pdf', compact('gurus'));
        return $pdf->download('data-guru-' . date('Y-m-d') . '.pdf');
    }
}
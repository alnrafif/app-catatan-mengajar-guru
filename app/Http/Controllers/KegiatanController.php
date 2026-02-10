<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class KegiatanController extends Controller
{
    
    private function findGuruForUser($user)
    {

        $guru = \App\Models\Guru::where('user_id', $user->id)->first();

        if (!$guru) {
            $userName = strtolower(trim($user->name));

            $guru = \App\Models\Guru::whereRaw('LOWER(nama) = ?', [$userName])->first();

            if (!$guru) {
                $guru = \App\Models\Guru::whereRaw('LOWER(nama) LIKE ?', ['%' . $userName . '%'])->first();
            }

            if (!$guru) {
                $nameVariations = $this->getNameVariations($userName);
                foreach ($nameVariations as $variation) {
                    $guru = \App\Models\Guru::whereRaw('LOWER(nama) LIKE ?', ['%' . $variation . '%'])->first();
                    if ($guru) break;
                }
            }
        }

        \Log::info('Guru lookup for user:', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'found_guru' => $guru ? $guru->nama : 'None',
            'guru_id' => $guru ? $guru->id : 'None',
            'guru_user_id' => $guru ? $guru->user_id : 'None'
        ]);
        
        return $guru;
    }

    private function getNameVariations($name)
    {
        $variations = [$name];

        if (str_contains($name, 'ratna')) {
            $variations[] = 'ratna dewi';
        }
        if (str_contains($name, 'bambang')) {
            $variations[] = 'bambang sutrisno';
        }
        if (str_contains($name, 'siti')) {
            $variations[] = 'siti aisyah';
        }
        if (str_contains($name, 'ahmad')) {
            $variations[] = 'ahmad hidayat';
            $variations[] = 'ahmad fadli';
        }
        if (str_contains($name, 'budi')) {
            $variations[] = 'budi santoso';
        }
        if (str_contains($name, 'sri')) {
            $variations[] = 'sri rahayu';
        }
        if (str_contains($name, 'joko')) {
            $variations[] = 'joko widodo';
        }
        if (str_contains($name, 'linda')) {
            $variations[] = 'linda sari';
        }
        if (str_contains($name, 'hendra')) {
            $variations[] = 'hendra gunawan';
        }
        if (str_contains($name, 'rina')) {
            $variations[] = 'rina melati';
        }
        if (str_contains($name, 'arief')) {
            $variations[] = 'arief rahman';
        }
        if (str_contains($name, 'susanti')) {
            $variations[] = 'susanti rini';
        }
        
        return $variations;
    }
    
    public function showGuruActivities($guru_id)
    {
        $guru = \App\Models\User::findOrFail($guru_id);

        $tanggal = request('tanggal');
        $kelas_id = request('kelas_id');
        $mapel_id = request('mapel_id');

        $query = Kegiatan::with(['kelas', 'mataPelajaran'])
            ->where('user_id', $guru_id);

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }
        
        if ($kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }
        
        if ($mapel_id) {
            $query->where('mapel_id', $mapel_id);
        }

        $kegiatans = $query->orderBy('tanggal', 'desc')->paginate(10);

        $kelas = \App\Models\Kelas::orderBy('nama_kelas')->get();
        $mapels = \App\Models\MataPelajaran::orderBy('nama_mapel')->get();
        
        return view('kegiatan.admin-guru-aktivitas', compact('guru', 'kegiatans', 'kelas', 'mapels'));
    }

    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {

            $search = request('search');
            $kelas_id = request('kelas_id');
            $tanggal = request('tanggal');

            $query = \App\Models\User::where('role', 'guru')
                ->whereHas('guru') // Only get users that have guru records
                ->with(['kegiatan', 'guru']);

            if ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            }
            
            if ($kelas_id) {

                $query->whereHas('kegiatan', function($q) use ($kelas_id) {
                    $q->where('kelas_id', $kelas_id);
                });
            }

            $gurus = $query->orderBy('name')->paginate(10);

            $gurus->getCollection()->transform(function ($guru) use ($tanggal) {
                $guru->kegiatan_count = $guru->kegiatan->count();
                
                if ($tanggal) {
                    $guru->kegiatan_hari_ini_count = $guru->kegiatan()
                        ->whereDate('tanggal', $tanggal)
                        ->count();
                } else {
                    $guru->kegiatan_hari_ini_count = $guru->kegiatan()
                        ->whereDate('tanggal', now())
                        ->count();
                }
                
                return $guru;
            });

            $kelas = \App\Models\Kelas::orderBy('nama_kelas')->get();
            
            return view('kegiatan.admin-guru-list', compact('gurus', 'kelas'));
        }

        $today = Carbon::today();
        $dayOfWeek = $today->dayOfWeek;

        $hariNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $hariIndonesia = $hariNames[$dayOfWeek];

        $guru = $this->findGuruForUser($user);
        
        if (!$guru) {

            $jadwalHariIni = collect([]);
            $kegiatanHariIni = collect([]);
            $kegiatanLookup = [];
        } else {
            $jadwalHariIni = Jadwal::with(['kelas', 'mataPelajaran'])
                ->where('guru_id', $guru->id)
                ->where('hari', $hariIndonesia)
                ->orderBy('jam_mulai')
                ->get();

            $kegiatanHariIni = Kegiatan::with(['kelas', 'mataPelajaran'])
                ->where('user_id', $user->id)
                ->where('tanggal', $today)
                ->get()
                ->keyBy('jadwal_id');

            $kegiatanLookup = $kegiatanHariIni->toArray();
        }

        \Log::info('Kegiatan for guru ' . $user->id . ' on ' . $today->format('Y-m-d') . ':', [
            'total_kegiatan' => $kegiatanHariIni->count(),
            'kegiatan_lookup' => $kegiatanLookup
        ]);
        
        return view('kegiatan.guru-index', compact('jadwalHariIni', 'kegiatanHariIni', 'kegiatanLookup'));
    }

    public function history()
    {
        $user = Auth::user();
        
        $kegiatans = Kegiatan::with(['kelas', 'mataPelajaran'])
            ->where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'desc')
            ->paginate(10);
            
        return view('kegiatan.histori', compact('kegiatans'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $mataPelajaran = MataPelajaran::all();
        
        return view('kegiatan.create', compact('kelas', 'mataPelajaran'));
    }

    public function createManual()
    {
        $kelas = Kelas::all();
        $mataPelajaran = MataPelajaran::all();

        $guru = $this->findGuruForUser(Auth::user());
        
        if ($guru) {
            $jadwals = Jadwal::with(['kelas', 'mataPelajaran'])
                ->where('guru_id', $guru->id)
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->get();
        } else {
            $jadwals = collect([]);
        }
        
        return view('kegiatan.create-manual', compact('kelas', 'mataPelajaran', 'jadwals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'nullable|exists:jadwals,id',
            'kelas_id' => 'required_without:jadwal_id|exists:kelas,id',
            'mata_pelajaran_id' => 'required_without:jadwal_id|exists:mata_pelajaran,id',
            'tanggal' => 'required_without:jadwal_id|date',
            'jam_mulai' => 'required_without:jadwal_id',
            'jam_selesai' => 'required_without:jadwal_id',
            'topik' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'metode_mengajar' => 'required|string|max:255',
            'media_pembelajaran' => 'nullable|string|max:255',
            'evaluasi' => 'nullable|string',
            'file_attachment' => 'nullable|file|mimes:pdf,doc,docx|max:2048'
        ]);

        $user = Auth::user();
        $today = Carbon::today();

        if ($request->filled('jadwal_id')) {
            $existingKegiatan = Kegiatan::where('jadwal_id', $request->jadwal_id)
                ->where('tanggal', $today)
                ->first();
                
            if ($existingKegiatan) {
                return redirect()->back()
                    ->with('error', 'Kegiatan untuk jadwal ini sudah diisi hari ini.')
                    ->withInput();
            }
        }

        $filePath = null;
        if ($request->hasFile('file_attachment')) {
            $file = $request->file('file_attachment');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('kegiatan-attachments', $fileName, 'public');
        }

        $kegiatanData = [
            'user_id' => $user->id,
            'topik' => $request->topik,
            'deskripsi' => $request->deskripsi,
            'metode_mengajar' => $request->metode_mengajar,
            'media_pembelajaran' => $request->media_pembelajaran,
            'evaluasi' => $request->evaluasi,
            'file_attachment' => $filePath
        ];

        if ($request->filled('jadwal_id')) {
            $jadwal = Jadwal::findOrFail($request->jadwal_id);
            $kegiatanData = array_merge($kegiatanData, [
                'jadwal_id' => $request->jadwal_id,
                'kelas_id' => $jadwal->kelas_id,
                'mata_pelajaran_id' => $jadwal->mata_pelajaran_id,
                'tanggal' => $today,
                'jam_mulai' => $jadwal->jam_mulai,
                'jam_selesai' => $jadwal->jam_selesai,
            ]);
        } else {

            $kegiatanData = array_merge($kegiatanData, [
                'kelas_id' => $request->kelas_id,
                'mata_pelajaran_id' => $request->mata_pelajaran_id,
                'tanggal' => $request->tanggal,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
            ]);
        }

        Kegiatan::create($kegiatanData);

        \Log::info('Kegiatan created for jadwal_id: ' . ($request->filled('jadwal_id') ? $request->jadwal_id : 'manual') . ' by user: ' . $user->id, [
            'data' => $kegiatanData
        ]);

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan mengajar berhasil disimpan!');
    }

    public function show(Kegiatan $kegiatan)
    {

        if (Auth::user()->role !== 'admin' && $kegiatan->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $kegiatan->load(['kelas', 'mataPelajaran', 'user']);
        
        return view('kegiatan.show', compact('kegiatan'));
    }

    public function edit(Kegiatan $kegiatan)
    {

        if (Auth::user()->role !== 'admin' && $kegiatan->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if (Auth::user()->role !== 'admin' && Carbon::parse($kegiatan->created_at)->diffInHours(now()) >= 24) {
            return redirect()->route('kegiatan.index')
                ->with('error', 'Tidak dapat mengedit kegiatan. Batas waktu 24 jam telah terlampaui.');
        }
        
        $kegiatan->load(['kelas', 'mataPelajaran']);
        $kelas = Kelas::all();
        $mataPelajaran = MataPelajaran::all();
        
        return view('kegiatan.edit', compact('kegiatan', 'kelas', 'mataPelajaran'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {

        if (Auth::user()->role !== 'admin' && $kegiatan->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if (Auth::user()->role !== 'admin' && Carbon::parse($kegiatan->created_at)->diffInHours(now()) >= 24) {
            return redirect()->back()
                ->with('error', 'Tidak dapat mengedit kegiatan. Batas waktu 24 jam telah terlampaui.')
                ->withInput();
        }

        $request->validate([
            'topik' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'metode_mengajar' => 'required|string|max:255',
            'media_pembelajaran' => 'nullable|string|max:255',
            'evaluasi' => 'nullable|string',
            'file_attachment' => 'nullable|file|mimes:pdf,doc,docx|max:2048'
        ]);

        $filePath = $kegiatan->file_attachment;
        if ($request->hasFile('file_attachment')) {

            if ($kegiatan->file_attachment) {
                Storage::disk('public')->delete($kegiatan->file_attachment);
            }
            
            $file = $request->file('file_attachment');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('kegiatan-attachments', $fileName, 'public');
        }

        $kegiatan->update([
            'topik' => $request->topik,
            'deskripsi' => $request->deskripsi,
            'metode_mengajar' => $request->metode_mengajar,
            'media_pembelajaran' => $request->media_pembelajaran,
            'evaluasi' => $request->evaluasi,
            'file_attachment' => $filePath
        ]);

        return redirect()->route('kegiatan.show', $kegiatan->id)
            ->with('success', 'Kegiatan mengajar berhasil diperbarui!');
    }

    public function destroy(Kegiatan $kegiatan)
    {

        if (Auth::user()->role !== 'admin' && $kegiatan->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if (Auth::user()->role !== 'admin' && Carbon::parse($kegiatan->created_at)->diffInHours(now()) >= 24) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus kegiatan. Batas waktu 24 jam telah terlampaui.');
        }

        if ($kegiatan->file_attachment) {
            Storage::disk('public')->delete($kegiatan->file_attachment);
        }

        $kegiatan->delete();

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan mengajar berhasil dihapus!');
    }

    public function myActivities()
    {
        $kegiatans = Kegiatan::with(['kelas', 'mataPelajaran'])
            ->where('user_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('kegiatan.my-activities', compact('kegiatans'));
    }
}

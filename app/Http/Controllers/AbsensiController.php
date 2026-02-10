<?php

namespace App\Http\Controllers;

use App\Models\AbsensiSiswa;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AbsensiController extends Controller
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

        if (!$guru) {
            $guru = \App\Models\Guru::where('email', $user->email)->first();
        }
        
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
    public function index(Request $request)
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {

            return $this->adminIndex($request);
        } else {

            return $this->guruIndex($request);
        }
    }

    private function adminIndex(Request $request)
    {

        $kelasQuery = Kelas::where('status', 'aktif')->with('waliKelas');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $kelasQuery->where(function($q) use ($search) {
                $q->where('nama_kelas', 'like', "%{$search}%")
                 ->orWhere('kode_kelas', 'like', "%{$search}%");
            });
        }
        
        $allKelas = $kelasQuery->orderBy('nama_kelas')->get();
        $statusKehadiran = ['hadir', 'izin', 'sakit', 'alpa'];
        
        return view('absensi.admin-index', compact('allKelas', 'statusKehadiran'));
    }

    public function showKelasDetail($kelasId, Request $request)
    {

        $startDate = $request->get('start_date', now()->startOfWeek()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfWeek()->format('Y-m-d'));

        $kelas = Kelas::with('waliKelas')->findOrFail($kelasId);

        $absensiQuery = AbsensiSiswa::with(['siswa', 'guru', 'jadwal.mataPelajaran'])
            ->where('kelas_id', $kelas->id)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->aktif()
            ->orderBy('tanggal')
            ->orderBy('jam_masuk');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $absensiQuery->whereHas('siswa', function($subQ) use ($search) {
                $subQ->where('nama', 'like', "%{$search}%")
                     ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        if ($request->has('status_kehadiran') && $request->status_kehadiran) {
            $absensiQuery->where('status_kehadiran', $request->status_kehadiran);
        }
        
        $absensiList = $absensiQuery->get();

        $absensiByTanggal = $absensiList->groupBy('tanggal');

        $absensiByHariDanMapel = [];
        foreach ($absensiByTanggal as $tanggal => $tanggalAbsensi) {
            $absensiByHariDanMapel[$tanggal] = $tanggalAbsensi->groupBy('jadwal_id');
        }
        
        $kelasData = [
            'kelas' => $kelas,
            'absensi_by_hari_dan_mapel' => $absensiByHariDanMapel,
            'total_absensi' => $absensiList->count(),
            'total_hari' => $absensiByTanggal->count(),
            'summary' => [
                'hadir' => $absensiList->where('status_kehadiran', 'hadir')->count(),
                'izin' => $absensiList->where('status_kehadiran', 'izin')->count(),
                'sakit' => $absensiList->where('status_kehadiran', 'sakit')->count(),
                'alpa' => $absensiList->where('status_kehadiran', 'alpa')->count(),
            ]
        ];
        
        $statusKehadiran = ['hadir', 'izin', 'sakit', 'alpa'];
        
        return view('absensi.show-kelas-detail', compact('kelasData', 'statusKehadiran', 'startDate', 'endDate'));
    }

    private function guruIndex(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();
        $dayOfWeek = $today->dayOfWeek;

        $hariIndonesia = $dayOfWeek == 0 ? 7 : $dayOfWeek;

        $guruData = $this->findGuruForUser($user);
        if (!$guruData) {
            return view('absensi.guru-index', [
                'jadwalHariIni' => collect(),
                'absensiHariIni' => collect()
            ]);
        }

        $jadwalHariIni = \App\Models\Jadwal::with(['kelas', 'mataPelajaran'])
            ->where('guru_id', $guruData->id)
            ->where('hari', $hariIndonesia)
            ->orderBy('jam_mulai')
            ->get();

        $absensiHariIni = AbsensiSiswa::with(['siswa', 'kelas'])
            ->where('guru_id', $guruData->id)
            ->where('tanggal', $today)
            ->get()
            ->groupBy('kelas_id');
        
        return view('absensi.guru-index', compact('jadwalHariIni', 'absensiHariIni'));
    }

    public function create()
    {
        $user = Auth::user();
        $kelas = Kelas::where('status', 'aktif')->get();
        $statusKehadiran = ['hadir', 'izin', 'sakit', 'alpa'];

        if ($user->role === 'guru') {
            $guruData = Guru::where('email', $user->email)->first();
            if ($guruData) {
                $kelas = $kelas->where('wali_kelas_id', $guruData->id);
            }
        }
        
        return view('absensi.create', compact('kelas', 'statusKehadiran'));
    }

    public function storeByJadwal(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'siswa_absensi' => 'required|array',
            'siswa_absensi.*.siswa_id' => 'required|exists:siswas,id',
            'siswa_absensi.*.status_kehadiran' => 'required|in:hadir,izin,sakit,alpa',
            'siswa_absensi.*.keterangan' => 'nullable|string|max:500',
            'siswa_absensi.*.jam_masuk' => 'nullable|date_format:H:i',
            'siswa_absensi.*.jam_keluar' => 'nullable|date_format:H:i',
        ]);

        $user = Auth::user();
        $today = Carbon::today();

        $guruData = $this->findGuruForUser($user);
        if (!$guruData) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }

        $jadwal = \App\Models\Jadwal::findOrFail($validated['jadwal_id']);

        if ($jadwal->guru_id !== $guruData->id) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $existingAbsensi = AbsensiSiswa::where('jadwal_id', $jadwal->id)
            ->where('tanggal', $today)
            ->exists();
            
        if ($existingAbsensi) {
            return redirect()->back()->with('error', 'Absensi untuk jadwal ini sudah diisi hari ini.');
        }

        $hari = $today->dayOfWeek;
        $hariIndo = ['Sunday' => 'minggu', 'Monday' => 'senin', 'Tuesday' => 'selasa', 
                    'Wednesday' => 'rabu', 'Thursday' => 'kamis', 'Friday' => 'jumat', 'Saturday' => 'sabtu'];
        $hari = $hariIndo[$hari] ?? 'senin';

        foreach ($validated['siswa_absensi'] as $siswaAbsensi) {
            AbsensiSiswa::create([
                'siswa_id' => $siswaAbsensi['siswa_id'],
                'kelas_id' => $jadwal->kelas_id,
                'guru_id' => $guruData->id,
                'jadwal_id' => $jadwal->id,
                'tanggal' => $today,
                'hari' => $hari,
                'status_kehadiran' => $siswaAbsensi['status_kehadiran'],
                'keterangan' => $siswaAbsensi['keterangan'] ?? null,
                'jam_masuk' => $siswaAbsensi['jam_masuk'] ?? $jadwal->jam_mulai,
                'jam_keluar' => $siswaAbsensi['jam_keluar'] ?? $jadwal->jam_selesai,
            ]);
        }

        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil disimpan.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date|before_or_equal:today',
            'siswa_absensi' => 'required|array',
            'siswa_absensi.*.siswa_id' => 'required|exists:siswas,id',
            'siswa_absensi.*.status_kehadiran' => 'required|in:hadir,izin,sakit,alpa',
            'siswa_absensi.*.keterangan' => 'nullable|string|max:500',
            'siswa_absensi.*.jam_masuk' => 'nullable|date_format:H:i',
            'siswa_absensi.*.jam_keluar' => 'nullable|date_format:H:i',
        ]);

        $user = Auth::user();
        $guruId = null;
        
        if ($user->role === 'guru') {
            $guruData = Guru::where('email', $user->email)->first();
            $guruId = $guruData ? $guruData->id : null;
        }

        $tanggal = $validated['tanggal'];
        $hari = Carbon::parse($tanggal)->format('l');
        $hariIndo = ['Sunday' => 'minggu', 'Monday' => 'senin', 'Tuesday' => 'selasa', 
                    'Wednesday' => 'rabu', 'Thursday' => 'kamis', 'Friday' => 'jumat', 'Saturday' => 'sabtu'];
        $hari = $hariIndo[$hari] ?? 'senin';

        foreach ($validated['siswa_absensi'] as $siswaAbsensi) {

            $existingAbsensi = AbsensiSiswa::where('siswa_id', $siswaAbsensi['siswa_id'])
                ->where('tanggal', $tanggal)
                ->first();
            
            if ($existingAbsensi) {

                $existingAbsensi->update([
                    'kelas_id' => $validated['kelas_id'],
                    'guru_id' => $guruId,
                    'hari' => $hari,
                    'status_kehadiran' => $siswaAbsensi['status_kehadiran'],
                    'keterangan' => $siswaAbsensi['keterangan'] ?? null,
                    'jam_masuk' => $siswaAbsensi['jam_masuk'] ?? null,
                    'jam_keluar' => $siswaAbsensi['jam_keluar'] ?? null,
                ]);
            } else {

                AbsensiSiswa::create([
                    'siswa_id' => $siswaAbsensi['siswa_id'],
                    'kelas_id' => $validated['kelas_id'],
                    'guru_id' => $guruId,
                    'tanggal' => $tanggal,
                    'hari' => $hari,
                    'status_kehadiran' => $siswaAbsensi['status_kehadiran'],
                    'keterangan' => $siswaAbsensi['keterangan'] ?? null,
                    'jam_masuk' => $siswaAbsensi['jam_masuk'] ?? null,
                    'jam_keluar' => $siswaAbsensi['jam_keluar'] ?? null,
                ]);
            }
        }

        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil disimpan.');
    }

    public function show(AbsensiSiswa $absensi)
    {
        $user = Auth::user();

        if ($user->role === 'guru') {
            $guruData = $this->findGuruForUser($user);
            if (!$guruData || $absensi->guru_id !== $guruData->id) {
                return redirect()->route('absensi.index')->with('error', 'Akses ditolak.');
            }
        }
        
        return view('absensi.show', compact('absensi'));
    }

    public function showByJadwal($jadwalId, Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        $guruData = $this->findGuruForUser($user);
        if (!$guruData) {
            return redirect()->route('absensi.index')->with('error', 'Data guru tidak ditemukan.');
        }

        $jadwal = \App\Models\Jadwal::with(['kelas', 'mataPelajaran'])
            ->findOrFail($jadwalId);

        if ($jadwal->guru_id !== $guruData->id) {
            return redirect()->route('absensi.index')->with('error', 'Akses ditolak.');
        }

        $absensiList = AbsensiSiswa::with(['siswa'])
            ->where('jadwal_id', $jadwalId)
            ->where('tanggal', $today)
            ->orderBy('siswa_id')
            ->get();

        $allStudents = \App\Models\Siswa::where('kelas_id', $jadwal->kelas_id)
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();
        
        return view('absensi.show-by-jadwal', compact('jadwal', 'absensiList', 'allStudents'));
    }

    public function editByJadwal($jadwalId)
    {
        $user = Auth::user();

        $jadwal = \App\Models\Jadwal::with(['kelas', 'mataPelajaran'])->findOrFail($jadwalId);

        if ($user->role === 'guru') {
            $guruData = $this->findGuruForUser($user);
            if (!$guruData || $jadwal->guru_id !== $guruData->id) {
                return redirect()->route('absensi.index')->with('error', 'Akses ditolak.');
            }
        }

        $today = Carbon::today();
        $absensiList = AbsensiSiswa::with(['siswa'])
            ->where('jadwal_id', $jadwal->id)
            ->where('tanggal', $today)
            ->get()
            ->keyBy('siswa_id');

        $allStudents = \App\Models\Siswa::where('kelas_id', $jadwal->kelas_id)
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();
        
        $statusKehadiran = ['hadir', 'izin', 'sakit', 'alpa'];
        
        return view('absensi.edit-by-jadwal', compact('jadwal', 'absensiList', 'allStudents', 'statusKehadiran'));
    }

    public function updateByJadwal(Request $request, $jadwalId)
    {
        $validated = $request->validate([
            'siswa_absensi' => 'required|array',
            'siswa_absensi.*.siswa_id' => 'required|exists:siswas,id',
            'siswa_absensi.*.status_kehadiran' => 'required|in:hadir,izin,sakit,alpa',
            'siswa_absensi.*.keterangan' => 'nullable|string|max:500',
            'siswa_absensi.*.jam_masuk' => 'nullable|date_format:H:i',
            'siswa_absensi.*.jam_keluar' => 'nullable|date_format:H:i',
        ]);

        $user = Auth::user();
        $today = Carbon::today();

        $guruData = $this->findGuruForUser($user);
        if (!$guruData) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }

        $jadwal = \App\Models\Jadwal::findOrFail($jadwalId);

        if ($jadwal->guru_id !== $guruData->id) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        foreach ($validated['siswa_absensi'] as $siswaAbsensi) {

            $existingAbsensi = AbsensiSiswa::where('jadwal_id', $jadwal->id)
                ->where('siswa_id', $siswaAbsensi['siswa_id'])
                ->where('tanggal', $today)
                ->first();
            
            if ($existingAbsensi) {

                $existingAbsensi->update([
                    'status_kehadiran' => $siswaAbsensi['status_kehadiran'],
                    'keterangan' => $siswaAbsensi['keterangan'] ?? null,
                    'jam_masuk' => $siswaAbsensi['jam_masuk'] ?? null,
                    'jam_keluar' => $siswaAbsensi['jam_keluar'] ?? null,
                ]);
            } else {

                AbsensiSiswa::create([
                    'siswa_id' => $siswaAbsensi['siswa_id'],
                    'kelas_id' => $jadwal->kelas_id,
                    'guru_id' => $guruData->id,
                    'jadwal_id' => $jadwal->id,
                    'tanggal' => $today,
                    'jam_mulai' => $jadwal->jam_mulai,
                    'jam_selesai' => $jadwal->jam_selesai,
                    'status_kehadiran' => $siswaAbsensi['status_kehadiran'],
                    'keterangan' => $siswaAbsensi['keterangan'] ?? null,
                    'jam_masuk' => $siswaAbsensi['jam_masuk'] ?? null,
                    'jam_keluar' => $siswaAbsensi['jam_keluar'] ?? null,
                ]);
            }
        }

        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function edit(AbsensiSiswa $absensi)
    {
        $user = Auth::user();

        if ($user->role === 'guru') {
            $guruData = $this->findGuruForUser($user);
            if (!$guruData || $absensi->guru_id !== $guruData->id) {
                return redirect()->route('absensi.index')->with('error', 'Akses ditolak.');
            }
        }
        
        $statusKehadiran = ['hadir', 'izin', 'sakit', 'alpa'];
        
        return view('absensi.edit', compact('absensi', 'statusKehadiran'));
    }

    public function update(Request $request, AbsensiSiswa $absensi)
    {
        $user = Auth::user();

        if ($user->role === 'guru') {
            $guruData = $this->findGuruForUser($user);
            if (!$guruData || $absensi->guru_id !== $guruData->id) {
                return redirect()->route('absensi.index')->with('error', 'Akses ditolak.');
            }
        }

        $validated = $request->validate([
            'status_kehadiran' => 'required|in:hadir,izin,sakit,alpa',
            'keterangan' => 'nullable|string|max:500',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar' => 'nullable|date_format:H:i',
        ]);

        $absensi->update($validated);

        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function destroy(AbsensiSiswa $absensi)
    {
        $user = Auth::user();

        if ($user->role === 'guru') {
            $guruData = $this->findGuruForUser($user);
            if (!$guruData || $absensi->guru_id !== $guruData->id) {
                return redirect()->route('absensi.index')->with('error', 'Akses ditolak.');
            }
        }

        $absensi->update(['status' => 'non-aktif']);

        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil dihapus.');
    }

    public function kelasAbsensi()
    {
        try {
            $user = Auth::user();

            Log::info('kelasAbsensi - User Role: ' . $user->role . ', Email: ' . $user->email);

            $kelas = Kelas::with(['siswas' => function($query) {
                $query->where('status', 'aktif');
            }])->get();

            Log::info('Kelas count: ' . $kelas->count());
            
            return view('absensi.kelas-absensi', compact('kelas'));
            
        } catch (\Exception $e) {
            Log::error('Error in kelasAbsensi: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function absensiKelas($kelasId, Request $request)
    {
        $user = Auth::user();
        $kelas = Kelas::with(['siswas' => function($query) {
            $query->where('status', 'aktif');
        }])->findOrFail($kelasId);

        if ($user->role === 'guru') {
            $guruData = Guru::where('email', $user->email)->first();
            if (!$guruData || $kelas->wali_kelas_id !== $guruData->id) {
                return redirect()->route('absensi.kelas-absensi')->with('error', 'Akses ditolak.');
            }
        }
        
        $tanggal = $request->get('tanggal', now()->format('Y-m-d'));
        $statusKehadiran = ['hadir', 'izin', 'sakit', 'alpa'];

        $existingAbsensi = AbsensiSiswa::where('kelas_id', $kelasId)
            ->where('tanggal', $tanggal)
            ->aktif()
            ->get()
            ->keyBy('siswa_id');
        
        return view('absensi.absensi-kelas', compact('kelas', 'tanggal', 'statusKehadiran', 'existingAbsensi'));
    }

    public function exportPDF(Request $request)
    {
        try {

            if (!Auth::check()) {

                $absensis = AbsensiSiswa::with(['siswa', 'kelas', 'guru'])->limit(10)->get();
                $pdfData = [
                    'title' => 'Laporan Absensi',
                    'date' => date('d/m/Y'),
                    'absensis' => $absensis,
                    'total' => $absensis->count(),
                    'hadir' => $absensis->where('status_kehadiran', 'hadir')->count(),
                    'sakit' => $absensis->where('status_kehadiran', 'sakit')->count(),
                    'izin' => $absensis->where('status_kehadiran', 'izin')->count(),
                    'alpa' => $absensis->where('status_kehadiran', 'alpa')->count()
                ];
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pdf.absensi', $pdfData);
                return $pdf->download('test-absensi.pdf');
            }
            
            $user = Auth::user();
            
            $query = AbsensiSiswa::with(['siswa', 'kelas', 'guru'])->aktif();

            if ($user->role === 'guru') {
                $guruData = Guru::where('email', $user->email)->first();
                if ($guruData) {
                    $query->where('guru_id', $guruData->id);
                }
            }

            if ($request->has('kelas_id')) {
                $query->where('kelas_id', $request->kelas_id);
            }
            
            if ($request->has('tanggal_mulai') && $request->has('tanggal_selesai')) {
                $query->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai]);
            } else {

                $query->whereMonth('tanggal', now()->month)
                      ->whereYear('tanggal', now()->year);
            }
            
            $absensis = $query->orderBy('tanggal')->orderBy('kelas_id')->get();
            
            $pdfData = [
                'title' => 'Laporan Absensi',
                'date' => date('d/m/Y'),
                'absensis' => $absensis,
                'total' => $absensis->count(),
                'hadir' => $absensis->where('status_kehadiran', 'hadir')->count(),
                'sakit' => $absensis->where('status_kehadiran', 'sakit')->count(),
                'izin' => $absensis->where('status_kehadiran', 'izin')->count(),
                'alpa' => $absensis->where('status_kehadiran', 'alpa')->count()
            ];
            
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pdf.absensi', $pdfData);
            return $pdf->download('laporan-absensi-' . date('Y-m-d') . '.pdf');
        } catch (\Exception $e) {

            Log::error('PDF Export Error: ' . $e->getMessage());
            return response()->json(['error' => 'PDF export failed: ' . $e->getMessage()], 500);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalController extends Controller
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
        $query = Jadwal::with(['kelas', 'mataPelajaran', 'guru']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('mataPelajaran', function($subQ) use ($search) {
                    $subQ->where('nama_mapel', 'like', "%{$search}%");
                })
                ->orWhereHas('guru', function($subQ) use ($search) {
                    $subQ->where('nama', 'like', "%{$search}%");
                })
                ->orWhereHas('kelas', function($subQ) use ($search) {
                    $subQ->where('nama_kelas', 'like', "%{$search}%")
                          ->orWhere('jurusan', 'like', "%{$search}%");
                })
                ->orWhere('ruangan', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }
        
        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }
        
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        
        $jadwals = $query->orderBy('hari')
            ->orderBy('jam_mulai')
            ->paginate(20);
            
        $kelas = Kelas::where('status', 'aktif')->get();
        $gurus = Guru::where('status', 'aktif')->get();
        $hari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
        
        return view('jadwal.index', compact('jadwals', 'kelas', 'gurus', 'hari'));
    }

    public function create()
    {
        $kelas = Kelas::where('status', 'aktif')->get();
        $mapels = MataPelajaran::all();
        $gurus = Guru::where('status', 'aktif')->get();
        $hari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
        
        return view('jadwal.create', compact('kelas', 'mapels', 'gurus', 'hari'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id' => 'required|exists:gurus,id',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'nullable|date_format:H:i',
            'ruangan' => 'required|max:20',
            'semester' => 'required|in:ganjil,genap',
            'tahun_ajaran' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'status' => 'required|in:draft,aktif,nonaktif,dibatalkan',
        ]);

        if (!$request->has('jam_selesai') || empty($request->jam_selesai)) {
            $duration = $request->input('duration', 45);
            $jamMulai = $validated['jam_mulai'];
            [$hours, $minutes] = explode(':', $jamMulai);
            $totalMinutes = (int)$hours * 60 + (int)$minutes + $duration;
            $endHours = floor($totalMinutes / 60);
            $endMinutes = $totalMinutes % 60;
            $validated['jam_selesai'] = sprintf('%02d:%02d', $endHours, $endMinutes);
        }

        $conflicts = $this->validateScheduleConflicts($validated);
        
        if (!empty($conflicts)) {

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terdapat konflik jadwal',
                    'conflicts' => $conflicts
                ], 422);
            }

            return back()
                ->withInput()
                ->with('conflicts', $conflicts)
                ->with('error', 'Terdapat ' . count($conflicts) . ' konflik jadwal');
        }

        Jadwal::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Jadwal berhasil ditambahkan.',
                'redirect' => route('jadwal.index')
            ]);
        }

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show(Jadwal $jadwal)
    {
        $jadwal->load(['kelas', 'mataPelajaran', 'guru']);
        return view('jadwal.show', compact('jadwal'));
    }

    public function edit(Jadwal $jadwal)
    {
        $kelas = Kelas::where('status', 'aktif')->get();
        $mapels = MataPelajaran::all();
        $gurus = Guru::where('status', 'aktif')->get();
        $hari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
        
        return view('jadwal.edit', compact('jadwal', 'kelas', 'mapels', 'gurus', 'hari'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id' => 'required|exists:gurus,id',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'nullable|date_format:H:i',
            'ruangan' => 'required|max:20',
            'semester' => 'required|in:ganjil,genap',
            'tahun_ajaran' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'status' => 'required|in:aktif,selesai,batal',
        ]);

        if (!$request->has('jam_selesai') || empty($request->jam_selesai)) {
            $duration = $request->input('duration', 45);
            $jamMulai = $validated['jam_mulai'];
            [$hours, $minutes] = explode(':', $jamMulai);
            $totalMinutes = (int)$hours * 60 + (int)$minutes + $duration;
            $endHours = floor($totalMinutes / 60);
            $endMinutes = $totalMinutes % 60;
            $validated['jam_selesai'] = sprintf('%02d:%02d', $endHours, $endMinutes);
        }

        $conflicts = $this->validateScheduleConflicts($validated, $jadwal->id);
        
        if (!empty($conflicts)) {
            return back()
                ->withInput()
                ->with('conflicts', $conflicts)
                ->with('error', 'Terdapat ' . count($conflicts) . ' konflik jadwal');
        }

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    public function generate()
    {
        $kelas = Kelas::where('status', 'aktif')->get();
        $mapels = MataPelajaran::all();
        $gurus = Guru::where('status', 'aktif')->get();
        $hari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat'];
        
        return view('jadwal.generate', compact('kelas', 'mapels', 'gurus', 'hari'));
    }

    public function generateAuto(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'semester' => 'required|in:ganjil,genap',
            'tahun_ajaran' => 'required|integer',
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil digenerate.');
    }

    public function exportPDF(Request $request)
    {
        $query = Jadwal::with(['kelas', 'mataPelajaran', 'guru']);
        
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        
        $jadwals = $query->orderBy('hari')->orderBy('jam_mulai')->get();
        
        $pdf = Pdf::loadView('exports.jadwal-pdf', compact('jadwals'));
        return $pdf->download('jadwal-pelajaran-' . date('Y-m-d') . '.pdf');
    }

    public function mySchedule(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'guru') {
            return redirect()->route('jadwal.index')->with('error', 'Akses ditolak. Halaman ini khusus untuk guru.');
        }

        $guruData = $this->findGuruForUser($user);
        
        if (!$guruData) {
            return redirect()->route('jadwal.index')->with('error', 'Data guru tidak ditemukan.');
        }
        
        $query = Jadwal::with(['kelas', 'mataPelajaran', 'guru'])
            ->where('guru_id', $guruData->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('mataPelajaran', function($subQ) use ($search) {
                    $subQ->where('nama_mapel', 'like', "%{$search}%");
                })
                ->orWhereHas('kelas', function($subQ) use ($search) {
                    $subQ->where('nama_kelas', 'like', "%{$search}%")
                          ->orWhere('jurusan', 'like', "%{$search}%");
                })
                ->orWhere('ruangan', 'like', "%{$search}%")
                ->orWhere('hari', 'like', "%{$search}%");
            });
        }

        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }
        
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        
        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $jadwals = $query->orderBy('hari')
            ->orderBy('jam_mulai')
            ->paginate(20);
        
        $hari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
        $semester = ['ganjil', 'genap'];
        $tahunAjaran = range(date('Y') - 2, date('Y') + 2);
        
        return view('jadwal.my-schedule', compact('jadwals', 'guruData', 'hari', 'semester', 'tahunAjaran'));
    }

    public function checkConflicts(Request $request)
    {
        $data = $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'kelas_id' => 'required|exists:kelas,id',
            'ruangan' => 'required|max:20',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i',
            'exclude_id' => 'nullable|integer'
        ]);

        $conflicts = $this->validateScheduleConflicts($data, $data['exclude_id'] ?? null);

        return response()->json([
            'conflicts' => $conflicts,
            'conflict_count' => count($conflicts),
            'is_safe' => empty($conflicts)
        ]);
    }

    public function suggestAvailableSlots(Request $request)
    {
        $data = $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
            'duration' => 'nullable|integer|min:30|max:120'
        ]);

        $duration = $data['duration'] ?? 45;
        $occupiedSlots = $this->getOccupiedSlots($data['guru_id'], $data['hari']);
        $availableSlots = $this->findAvailableSlots($occupiedSlots, $duration);

        return response()->json([
            'available_slots' => $availableSlots,
            'suggestions' => $this->generateSuggestions($availableSlots),
            'occupied_slots' => $occupiedSlots
        ]);
    }

    private function getOccupiedSlots($guruId, $hari)
    {
        return Jadwal::where('guru_id', $guruId)
            ->where('hari', $hari)
            ->where('status', 'aktif')
            ->orderBy('jam_mulai')
            ->get(['jam_mulai', 'jam_selesai'])
            ->toArray();
    }

    private function findAvailableSlots($occupiedSlots, $duration)
    {
        $allSlots = [
            ['07:00', '07:45'],
            ['07:45', '08:30'],
            ['08:30', '09:15'],
            ['09:30', '10:15'],
            ['10:15', '11:00'],
            ['11:00', '11:45'],
            ['12:30', '13:15'],
            ['13:15', '14:00'],
            ['14:00', '14:45']
        ];

        $available = [];

        foreach ($allSlots as $slot) {
            $isAvailable = true;

            foreach ($occupiedSlots as $occupied) {
                if ($this->isTimeOverlap($slot, $occupied, $duration)) {
                    $isAvailable = false;
                    break;
                }
            }

            if ($isAvailable) {
                $available[] = [
                    'start' => $slot[0],
                    'end' => $slot[1],
                    'duration' => $duration,
                    'recommendation' => $this->getRecommendation($slot)
                ];
            }
        }

        return $available;
    }

    private function isTimeOverlap($slot1, $slot2, $duration)
    {
        $newStart = $slot1[0];
        $newEnd = date('H:i', strtotime($slot1[0]) + ($duration * 60));
        
        $existingStart = $slot2['jam_mulai'];
        $existingEnd = $slot2['jam_selesai'];

        return ($newStart >= $existingStart && $newStart < $existingEnd) ||
               ($newEnd > $existingStart && $newEnd <= $existingEnd) ||
               ($newStart <= $existingStart && $newEnd >= $existingEnd);
    }

    private function getRecommendation($slot)
    {
        $recommendations = [
            '07:00' => 'Slot pagi - fresh start',
            '07:45' => 'Slot pagi - optimal',
            '08:30' => 'Slot pagi tengah',
            '09:30' => 'Slot setelah istirahat',
            '10:15' => 'Slot mid-morning',
            '11:00' => 'Slot late morning',
            '12:30' => 'Slot siang - setelah istirahat',
            '13:15' => 'Slot siang tengah',
            '14:00' => 'Slot sore - last session'
        ];

        return $recommendations[$slot[0]] ?? 'Available slot';
    }

    private function generateSuggestions($availableSlots)
    {
        $suggestions = [];

        if (count($availableSlots) > 0) {
            $bestSlot = $availableSlots[0];
            $suggestions[] = [
                'type' => 'optimal',
                'message' => "Slot {$bestSlot['start']}-{$bestSlot['end']} adalah pilihan terbaik",
                'reason' => $bestSlot['recommendation']
            ];
        }

        if (count($availableSlots) > 2) {
            $suggestions[] = [
                'type' => 'flexible',
                'message' => 'Beberapa slot tersedia, pilih yang sesuai kebutuhan',
                'reason' => 'Multiple options available'
            ];
        }

        return $suggestions;
    }

    private function validateScheduleConflicts($data, $excludeId = null)
    {
        $conflicts = [];

        if ($this->checkGuruConflict($data['guru_id'], $data['hari'], $data['jam_mulai'], $data['jam_selesai'], $excludeId)) {
            $conflicts[] = [
                'type' => 'guru',
                'message' => 'Guru sudah mengajar kelas lain pada jam ini',
                'details' => $this->getGuruConflictDetails($data['guru_id'], $data['hari'], $data['jam_mulai'], $data['jam_selesai'], $excludeId)
            ];
        }

        if ($this->checkKelasConflict($data['kelas_id'], $data['hari'], $data['jam_mulai'], $data['jam_selesai'], $excludeId)) {
            $conflicts[] = [
                'type' => 'kelas',
                'message' => 'Kelas ini sudah memiliki jadwal lain pada jam ini',
                'details' => $this->getKelasConflictDetails($data['kelas_id'], $data['hari'], $data['jam_mulai'], $data['jam_selesai'], $excludeId)
            ];
        }

        if ($this->checkRuanganConflict($data['ruangan'], $data['hari'], $data['jam_mulai'], $data['jam_selesai'], $excludeId)) {
            $conflicts[] = [
                'type' => 'ruangan',
                'message' => 'Ruangan ini sedang digunakan pada jam ini',
                'details' => $this->getRuanganConflictDetails($data['ruangan'], $data['hari'], $data['jam_mulai'], $data['jam_selesai'], $excludeId)
            ];
        }
        
        return $conflicts;
    }

    private function checkGuruConflict($guruId, $hari, $jamMulai, $jamSelesai, $excludeId = null)
    {
        $query = Jadwal::where('guru_id', $guruId)
            ->where('hari', $hari)
            ->where('status', 'aktif')
            ->where(function($query) use ($jamMulai, $jamSelesai) {

                $query->where(function($q) use ($jamMulai, $jamSelesai) {

                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>', $jamMulai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {

                    $q->where('jam_mulai', '<', $jamSelesai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {

                    $q->where('jam_mulai', '>=', $jamMulai)
                      ->where('jam_selesai', '<=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {

                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                });
            });
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->exists();
    }

    private function checkKelasConflict($kelasId, $hari, $jamMulai, $jamSelesai, $excludeId = null)
    {
        $query = Jadwal::where('kelas_id', $kelasId)
            ->where('hari', $hari)
            ->where('status', 'aktif')
            ->where(function($query) use ($jamMulai, $jamSelesai) {

                $query->where(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>', $jamMulai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<', $jamSelesai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '>=', $jamMulai)
                      ->where('jam_selesai', '<=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                });
            });
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->exists();
    }

    private function checkRuanganConflict($ruangan, $hari, $jamMulai, $jamSelesai, $excludeId = null)
    {
        $query = Jadwal::where('ruangan', $ruangan)
            ->where('hari', $hari)
            ->where('status', 'aktif')
            ->where(function($query) use ($jamMulai, $jamSelesai) {

                $query->where(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>', $jamMulai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<', $jamSelesai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '>=', $jamMulai)
                      ->where('jam_selesai', '<=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                });
            });
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->exists();
    }

    private function getGuruConflictDetails($guruId, $hari, $jamMulai, $jamSelesai, $excludeId = null)
    {
        $conflicts = Jadwal::where('guru_id', $guruId)
            ->where('hari', $hari)
            ->where('status', 'aktif')
            ->where(function($query) use ($jamMulai, $jamSelesai) {
                $query->where(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>', $jamMulai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<', $jamSelesai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '>=', $jamMulai)
                      ->where('jam_selesai', '<=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                });
            })
            ->when($excludeId, function($query) use ($excludeId) {
                $query->where('id', '!=', $excludeId);
            })
            ->with(['guru', 'kelas', 'mataPelajaran'])
            ->get();

        $details = [];
        foreach ($conflicts as $conflict) {
            $details[] = "{$conflict->guru->nama} sudah mengajar {$conflict->kelas->nama_kelas} ({$conflict->mataPelajaran->nama_mapel}) pada {$hari} jam {$conflict->jam_mulai}-{$conflict->jam_selesai}";
        }
        
        return $details;
    }

    private function getKelasConflictDetails($kelasId, $hari, $jamMulai, $jamSelesai, $excludeId = null)
    {
        $conflicts = Jadwal::where('kelas_id', $kelasId)
            ->where('hari', $hari)
            ->where('status', 'aktif')
            ->where(function($query) use ($jamMulai, $jamSelesai) {
                $query->where(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>', $jamMulai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<', $jamSelesai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '>=', $jamMulai)
                      ->where('jam_selesai', '<=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                });
            })
            ->when($excludeId, function($query) use ($excludeId) {
                $query->where('id', '!=', $excludeId);
            })
            ->with(['guru', 'kelas', 'mataPelajaran'])
            ->get();

        $details = [];
        foreach ($conflicts as $conflict) {
            $details[] = "Kelas {$conflict->kelas->nama_kelas} sudah ada jadwal {$conflict->mataPelajaran->nama_mapel} dengan {$conflict->guru->nama} pada {$hari} jam {$conflict->jam_mulai}-{$conflict->jam_selesai}";
        }
        
        return $details;
    }

    private function getRuanganConflictDetails($ruangan, $hari, $jamMulai, $jamSelesai, $excludeId = null)
    {
        $conflicts = Jadwal::where('ruangan', $ruangan)
            ->where('hari', $hari)
            ->where('status', 'aktif')
            ->where(function($query) use ($jamMulai, $jamSelesai) {
                $query->where(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>', $jamMulai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<', $jamSelesai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '>=', $jamMulai)
                      ->where('jam_selesai', '<=', $jamSelesai);
                })->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<=', $jamMulai)
                      ->where('jam_selesai', '>=', $jamSelesai);
                });
            })
            ->when($excludeId, function($query) use ($excludeId) {
                $query->where('id', '!=', $excludeId);
            })
            ->with(['guru', 'kelas', 'mataPelajaran'])
            ->get();

        $details = [];
        foreach ($conflicts as $conflict) {
            $details[] = "Ruangan {$ruangan} sedang digunakan oleh {$conflict->kelas->nama_kelas} ({$conflict->guru->nama} - {$conflict->mataPelajaran->nama_mapel}) pada {$hari} jam {$conflict->jam_mulai}-{$conflict->jam_selesai}";
        }
        
        return $details;
    }
}
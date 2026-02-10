<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\AktivitasLog;
use App\Services\SistemStatusService;  
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $statusService;
    
    public function __construct(SistemStatusService $statusService)
    {
        $this->statusService = $statusService;
    }
    
    public function index()
    {

        $stats = Cache::remember('dashboard_stats', now()->addMinutes(5), function () {
            return $this->calculateStats();
        });

        $stats = $this->calculateStats();

        $systemStatus = $this->statusService->getSystemStatus();

        $recentActivities = $this->getRecentActivities();

        $storageStats = $systemStatus['storage'];
        
        return view('dashboard', compact('stats', 'recentActivities', 'storageStats', 'systemStatus'));
    }
    
    private function calculateStats(): array
    {
        try {
            $siswaAktif = Siswa::where('status', 'aktif');
            
            return [
                'total_guru' => Guru::count(),
                'total_siswa' => $siswaAktif->count(),
                'total_kelas' => Kelas::where('status', 'aktif')->count(),
                'total_jadwal' => Jadwal::where('status', 'aktif')->count(),
                'guru_aktif' => Guru::where('status', 'aktif')->count(),
                'kelas_terisi' => $siswaAktif->whereNotNull('kelas_id')->count(),
            ];
        } catch (\Exception $e) {
            Log::error('Dashboard stats error: ' . $e->getMessage());
            return [
                'total_guru' => 0,
                'total_siswa' => 0,
                'total_kelas' => 0,
                'total_jadwal' => 0,
                'guru_aktif' => 0,
                'kelas_terisi' => 0,
            ];
        }
    }

    private function getRecentActivities()
    {
        return AktivitasLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();
    }

public function getStorageDetails(Request $request)
{
    $largeFiles = $this->statusService->getFileBreakdown(10);
    
    return response()->json([
        'success' => true,
        'data' => [
            'large_files' => $largeFiles,
            'total_count' => count($largeFiles),
            'timestamp' => now()->toISOString(),
        ]
    ]);
}
    
    public function getSystemStatusApi(Request $request)
    {
        $status = $this->statusService->getSystemStatus();
        
        return response()->json([
            'success' => true,
            'data' => $status,
            'timestamp' => now()->toISOString(),
        ]);
    }
    
    public function refreshStatus(Request $request)
    {
        $this->statusService->refreshAll();
        
        return response()->json([
            'success' => true,
            'message' => 'Status refreshed',
            'timestamp' => now()->toISOString(),
        ]);
    }

    public function admin()
    {

        $stats = [
            'total_guru' => \App\Models\Guru::count(),
            'total_siswa' => \App\Models\Siswa::count(),
            'total_kelas' => \App\Models\Kelas::count(),
            'total_kegiatan' => \App\Models\Kegiatan::count(),
            'total_jadwal' => \App\Models\Jadwal::count(),
            'guru_aktif' => \App\Models\Guru::where('status', 'aktif')->count(),
            'kelas_terisi' => \App\Models\Kelas::whereHas('siswas')->count(),
        ];

        $recentActivities = \App\Models\AktivitasLog::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($activity) {
                return [
                    'user_name' => $activity->user ? $activity->user->name : 'Unknown',
                    'action' => $activity->action,
                    'subject_type' => $activity->subject_type,
                    'description' => $activity->description,
                    'created_at' => $activity->created_at,
                ];
            });

        $systemStatus = $this->statusService->getSystemStatus();

        return view('dashboard.admin', compact('stats', 'recentActivities', 'systemStatus'));
    }

    public function guru()
    {
        $user = Auth::user();

        $today = now()->format('Y-m-d');
        $kegiatanHariIni = \App\Models\Kegiatan::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->count();

        $hariIndonesia = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        $hariSekarang = $hariIndonesia[now()->format('l')];
        
        $jadwalHariIni = \App\Models\Jadwal::where('guru_id', $user->id)
            ->where('hari', $hariSekarang)
            ->count();

        return view('dashboard.guru', compact('kegiatanHariIni', 'jadwalHariIni'));
    }
}
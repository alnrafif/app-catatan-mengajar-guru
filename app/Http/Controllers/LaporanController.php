<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\MataPelajaran;
use App\Models\AbsensiSiswa;
use App\Models\AktivitasLog;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function guru(Request $request)
    {
        $query = Guru::query();
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $gurus = $query->orderBy('nama')->get();
        
        if ($request->has('export')) {
            $data = [
                'title' => 'Laporan Data Guru',
                'date' => date('d/m/Y'),
                'gurus' => $gurus,
                'total' => $gurus->count(),
                'aktif' => $gurus->where('status', 'aktif')->count(),
                'cuti' => $gurus->where('status', 'cuti')->count(),
                'non_aktif' => $gurus->where('status', 'non-aktif')->count()
            ];
            
            $pdf = Pdf::loadView('laporan.pdf.guru', $data);
            return $pdf->download('laporan-guru-' . date('Y-m-d') . '.pdf');
        }
        
        return view('laporan.guru', compact('gurus'));
    }

    public function siswa(Request $request)
    {
        $query = Siswa::with('kelas');
        
        if ($request->has('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $siswas = $query->orderBy('nama')->get();
        $kelas = Kelas::where('status', 'aktif')->get();
        
        if ($request->has('export')) {
            $data = [
                'title' => 'Laporan Data Siswa',
                'date' => date('d/m/Y'),
                'siswas' => $siswas,
                'total' => $siswas->count(),
                'aktif' => $siswas->where('status', 'aktif')->count(),
                'alumni' => $siswas->where('status', 'alumni')->count(),
                'pindah' => $siswas->where('status', 'pindah')->count(),
                'keluar' => $siswas->where('status', 'keluar')->count()
            ];
            
            $pdf = Pdf::loadView('laporan.pdf.siswa', $data);
            return $pdf->download('laporan-siswa-' . date('Y-m-d') . '.pdf');
        }
        
        return view('laporan.siswa', compact('siswas', 'kelas'));
    }

    public function kelas(Request $request)
    {
        $query = Kelas::with(['guru', 'siswas']);
        
        if ($request->has('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }
        
        if ($request->has('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }
        
        $kelas = $query->orderBy('tingkat')->orderBy('nama_kelas')->get();
        
        if ($request->has('export')) {
            $data = [
                'title' => 'Laporan Data Kelas',
                'date' => date('d/m/Y'),
                'kelas' => $kelas,
                'total' => $kelas->count(),
                'total_siswa' => $kelas->sum('jumlah_siswa')
            ];
            
            $pdf = Pdf::loadView('laporan.pdf.kelas', $data);
            return $pdf->download('laporan-kelas-' . date('Y-m-d') . '.pdf');
        }
        
        return view('laporan.kelas', compact('kelas'));
    }

    public function jadwal(Request $request)
    {
        $query = Jadwal::with(['kelas', 'mataPelajaran', 'guru']);
        
        if ($request->has('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        
        if ($request->has('semester')) {
            $query->where('semester', $request->semester);
        }
        
        if ($request->has('hari')) {
            $query->where('hari', $request->hari);
        }
        
        $jadwals = $query->orderBy('hari')->orderBy('jam_mulai')->get();
        $kelas = Kelas::where('status', 'aktif')->get();
        $hari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
        
        if ($request->has('export')) {
            $data = [
                'title' => 'Laporan Jadwal Pelajaran',
                'date' => date('d/m/Y'),
                'jadwals' => $jadwals,
                'total' => $jadwals->count()
            ];
            
            $pdf = Pdf::loadView('laporan.pdf.jadwal', $data);
            return $pdf->download('laporan-jadwal-' . date('Y-m-d') . '.pdf');
        }
        
        return view('laporan.jadwal', compact('jadwals', 'kelas', 'hari'));
    }

    public function export($type)
    {
        switch ($type) {
            case 'guru':
                $data = Guru::all();
                $pdfData = [
                    'title' => 'Laporan Data Guru',
                    'date' => date('d/m/Y'),
                    'gurus' => $data,
                    'total' => $data->count(),
                    'aktif' => $data->where('status', 'aktif')->count(),
                    'cuti' => $data->where('status', 'cuti')->count(),
                    'non_aktif' => $data->where('status', 'non-aktif')->count()
                ];
                $pdf = Pdf::loadView('laporan.pdf.guru', $pdfData);
                break;
                
            case 'siswa':
                $data = Siswa::with('kelas')->get();
                $pdfData = [
                    'title' => 'Laporan Data Siswa',
                    'date' => date('d/m/Y'),
                    'siswas' => $data,
                    'total' => $data->count()
                ];
                $pdf = Pdf::loadView('laporan.pdf.siswa', $pdfData);
                break;
                
            case 'kelas':
                $data = Kelas::with(['guru', 'siswas'])->get();
                $pdfData = [
                    'title' => 'Laporan Data Kelas',
                    'date' => date('d/m/Y'),
                    'kelas' => $data,
                    'total' => $data->count()
                ];
                $pdf = Pdf::loadView('laporan.pdf.kelas', $pdfData);
                break;
                
            case 'jadwal':
                $data = Jadwal::with(['kelas', 'mataPelajaran', 'guru'])->get();
                $pdfData = [
                    'title' => 'Laporan Jadwal Pelajaran',
                    'date' => date('d/m/Y'),
                    'jadwals' => $data,
                    'total' => $data->count()
                ];
                $pdf = Pdf::loadView('laporan.pdf.jadwal', $pdfData);
                break;
                
            case 'mata-pelajaran':
                $data = MataPelajaran::all();
                $pdfData = [
                    'title' => 'Laporan Mata Pelajaran',
                    'date' => date('d/m/Y'),
                    'mataPelajaran' => $data,
                    'total' => $data->count()
                ];
                $pdf = Pdf::loadView('laporan.pdf.mata-pelajaran', $pdfData);
                break;
                
            case 'absensi':
                $data = AbsensiSiswa::with(['siswa', 'kelas', 'guru'])->get();
                $pdfData = [
                    'title' => 'Laporan Absensi',
                    'date' => date('d/m/Y'),
                    'absensis' => $data,
                    'total' => $data->count(),
                    'hadir' => $data->where('status_kehadiran', 'hadir')->count(),
                    'sakit' => $data->where('status_kehadiran', 'sakit')->count(),
                    'izin' => $data->where('status_kehadiran', 'izin')->count(),
                    'alpa' => $data->where('status_kehadiran', 'alpa')->count()
                ];
                $pdf = Pdf::loadView('laporan.pdf.absensi', $pdfData);
                break;
                
            case 'histori':
                $data = AktivitasLog::with(['user'])->get();
                $pdfData = [
                    'title' => 'Laporan Histori Aktivitas',
                    'date' => date('d/m/Y'),
                    'activities' => $data,
                    'total' => $data->count()
                ];
                $pdf = Pdf::loadView('laporan.pdf.histori', $pdfData);
                break;
                
            default:
                return redirect()->route('laporan.index')->with('error', 'Jenis laporan tidak valid.');
        }
        
        return $pdf->download('laporan-' . $type . '-' . date('Y-m-d') . '.pdf');
    }
}
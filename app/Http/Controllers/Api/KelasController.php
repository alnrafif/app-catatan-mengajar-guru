<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function getSiswa($kelasId)
    {
        try {

            if (!auth()->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login untuk mengakses data ini'
                ], 401);
            }

            $kelas = Kelas::with(['siswas' => function($query) {
                $query->where('status', 'aktif')
                      ->orderBy('nama');
            }])->find($kelasId);
            
            if (!$kelas) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kelas tidak ditemukan'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => $kelas->siswas,
                'message' => 'Data siswa berhasil dimuat',
                'debug' => [
                    'kelas_id' => $kelas->id,
                    'kelas_nama' => $kelas->nama_kelas,
                    'jumlah_siswa' => $kelas->siswas->count(),
                    'user_authenticated' => auth()->check(),
                    'user_id' => auth()->id()
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data siswa: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
}

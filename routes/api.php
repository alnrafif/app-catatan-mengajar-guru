<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KelasController;

Route::get('/test-api/{kelasId}', function($kelasId) {
    try {
        $kelas = \App\Models\Kelas::with(['siswas' => function($query) {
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
                'jumlah_siswa' => $kelas->siswas->count()
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal memuat data siswa: ' . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

Route::middleware('auth')->group(function () {

    Route::get('/kelas/{kelasId}/siswa', [KelasController::class, 'getSiswa']);
});

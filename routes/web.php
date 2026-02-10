<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AktivitasLogController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SistemLogController;
use App\Http\Controllers\HistoriController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\FiturAplikasiController;
use Illuminate\Support\Facades\Auth;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('dashboard.admin');
        } elseif (Auth::user()->role === 'guru') {
            return redirect()->route('dashboard.guru');
        }
    }
    return redirect()->route('login');
})->middleware('auth')->name('dashboard');

Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->middleware(['auth', 'role:admin'])->name('dashboard.admin');

Route::get('/dashboard/guru', [DashboardController::class, 'guru'])->middleware(['auth', 'role:guru', 'check.permission:dashboard'])->name('dashboard.guru');

Route::get('/test-middleware', function () {
    $user = Auth::user();
    if (!$user) {
        return 'Not authenticated';
    }
    
    return 'User: ' . $user->role . ' | Permission Dashboard: ' . \App\Models\Setting::get('permission_dashboard', '1');
})->middleware(['auth', 'check.permission:dashboard']);

Route::get('/fitur-aplikasi', [FiturAplikasiController::class, 'index'])->name('fitur-aplikasi.index')->middleware('auth');

Route::middleware(['auth'])->group(function () {

    Route::prefix('system-status')->group(function () {
        Route::get('/', [DashboardController::class, 'getSystemStatusApi'])->name('system-status');
        Route::post('/refresh', [DashboardController::class, 'refreshStatus'])->name('system-status.refresh');
    });
});

Route::prefix('guru')->middleware(['auth'])->group(function () {
    Route::get('/', [GuruController::class, 'index'])->name('guru.index')->middleware('check.permission:data_guru');
    Route::get('/create', [GuruController::class, 'create'])->name('guru.create')->middleware('check.permission:data_guru');
    Route::post('/', [GuruController::class, 'store'])->name('guru.store')->middleware('check.permission:data_guru');
    Route::get('/{guru}', [GuruController::class, 'show'])->name('guru.show')->middleware('check.permission:data_guru');
    Route::get('/{guru}/edit', [GuruController::class, 'edit'])->name('guru.edit')->middleware('check.permission:data_guru');
    Route::put('/{guru}', [GuruController::class, 'update'])->name('guru.update')->middleware('check.permission:data_guru');
    Route::delete('/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy')->middleware('check.permission:data_guru');
});

Route::prefix('siswa')->middleware(['auth'])->group(function () {
    Route::get('/', [SiswaController::class, 'index'])->name('siswa.index')->middleware('check.permission:data_siswa');
    Route::get('/create', [SiswaController::class, 'create'])->name('siswa.create')->middleware('check.permission:data_siswa');
    Route::post('/', [SiswaController::class, 'store'])->name('siswa.store')->middleware('check.permission:data_siswa');
    Route::get('/{siswa}', [SiswaController::class, 'show'])->name('siswa.show')->middleware('check.permission:data_siswa');
    Route::get('/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswa.edit')->middleware('check.permission:data_siswa');
    Route::put('/{siswa}', [SiswaController::class, 'update'])->name('siswa.update')->middleware('check.permission:data_siswa');
    Route::delete('/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy')->middleware('check.permission:data_siswa');
});

Route::prefix('kelas')->middleware(['auth'])->group(function () {
    Route::get('/', [KelasController::class, 'index'])->name('kelas.index')->middleware('check.permission:data_kelas');
    Route::get('/create', [KelasController::class, 'create'])->name('kelas.create')->middleware('check.permission:data_kelas');
    Route::post('/', [KelasController::class, 'store'])->name('kelas.store')->middleware('check.permission:data_kelas');
    Route::get('/{kelas}', [KelasController::class, 'show'])->name('kelas.show')->middleware('check.permission:data_kelas');
    Route::get('/{kelas}/edit', [KelasController::class, 'edit'])->name('kelas.edit')->middleware('check.permission:data_kelas');
    Route::put('/{kelas}', [KelasController::class, 'update'])->name('kelas.update')->middleware('check.permission:data_kelas');
    Route::delete('/{kelas}', [KelasController::class, 'destroy'])->name('kelas.destroy')->middleware('check.permission:data_kelas');
});

Route::get('/jadwal/saya', [JadwalController::class, 'mySchedule'])->name('jadwal.my-schedule')->middleware(['auth', 'role:guru', 'check.permission:jadwal']);

Route::prefix('jadwal')->middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('jadwal', JadwalController::class);
    Route::get('/generate', [JadwalController::class, 'generate'])->name('jadwal.generate');
    Route::post('/generate', [JadwalController::class, 'generateStore'])->name('jadwal.generate.store');
});

Route::prefix('jadwal')->group(function () {
    Route::post('/check-conflicts', [JadwalController::class, 'checkConflicts'])->name('jadwal.check-conflicts');
    Route::post('/suggest-slots/{guru_id}/{hari}', [JadwalController::class, 'suggestAvailableSlots'])->name('jadwal.suggest-slots');
});

Route::prefix('mapel')->middleware(['auth'])->group(function () {
    Route::get('/', [MataPelajaranController::class, 'index'])->name('mapel.index')->middleware('check.permission:mapel');
    Route::get('/create', [MataPelajaranController::class, 'create'])->name('mapel.create')->middleware('check.permission:mapel');
    Route::post('/', [MataPelajaranController::class, 'store'])->name('mapel.store')->middleware('check.permission:mapel');
    Route::get('/{mapel}', [MataPelajaranController::class, 'show'])->name('mapel.show')->middleware('check.permission:mapel');
    Route::get('/{mapel}/edit', [MataPelajaranController::class, 'edit'])->name('mapel.edit')->middleware('check.permission:mapel');
    Route::put('/{mapel}', [MataPelajaranController::class, 'update'])->name('mapel.update')->middleware('check.permission:mapel');
    Route::delete('/{mapel}', [MataPelajaranController::class, 'destroy'])->name('mapel.destroy')->middleware('check.permission:mapel');
});

Route::prefix('kegiatan')->middleware(['auth', 'role:guru', 'check.permission:kegiatan'])->group(function () {
    Route::get('/', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/history', [KegiatanController::class, 'history'])->name('kegiatan.history');
    Route::get('/create', [KegiatanController::class, 'create'])->name('kegiatan.create');
    Route::get('/create-manual', [KegiatanController::class, 'createManual'])->name('kegiatan.create.manual');
    Route::post('/', [KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::get('/{kegiatan}', [KegiatanController::class, 'show'])->name('kegiatan.show');
    Route::get('/{kegiatan}/edit', [KegiatanController::class, 'edit'])->name('kegiatan.edit');
    Route::put('/{kegiatan}', [KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::delete('/{kegiatan}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');
    Route::get('/my-activities', [KegiatanController::class, 'myActivities'])->name('kegiatan.my-activities');
});

Route::prefix('admin/kegiatan')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [KegiatanController::class, 'index'])->name('admin.kegiatan.index');
    Route::get('/guru/{guru_id}', [KegiatanController::class, 'showGuruActivities'])->name('admin.kegiatan.guru');
    Route::get('/create', [KegiatanController::class, 'create'])->name('admin.kegiatan.create');
    Route::post('/', [KegiatanController::class, 'store'])->name('admin.kegiatan.store');
    Route::get('/{kegiatan}', [KegiatanController::class, 'show'])->name('admin.kegiatan.show');
    Route::get('/{kegiatan}/edit', [KegiatanController::class, 'edit'])->name('admin.kegiatan.edit');
    Route::put('/{kegiatan}', [KegiatanController::class, 'update'])->name('admin.kegiatan.update');
    Route::delete('/{kegiatan}', [KegiatanController::class, 'destroy'])->name('admin.kegiatan.destroy');
});

Route::get('/test-auth', function() {
    if (!Auth::check()) {
        return 'Not authenticated';
    }
    return 'Authenticated - User: ' . Auth::user()->name . ' Role: ' . Auth::user()->role;
});

Route::get('/test-auth-only', function() {
    return 'Auth only - User: ' . Auth::user()->name . ' Role: ' . Auth::user()->role;
})->middleware('auth');

Route::get('/test-role', function() {
    return 'Role test - User: ' . Auth::user()->name . ' Role: ' . Auth::user()->role;
})->middleware(['auth', 'role:guru']);

Route::get('/test-check-permission', function() {
    return 'Check permission test - User: ' . Auth::user()->name . ' Role: ' . Auth::user()->role;
})->middleware(['auth', 'role:guru', 'check.permission:absensi']);

Route::prefix('absensi')->middleware(['auth', 'anyRole:admin,guru', 'check.permission:absensi'])->group(function () {
    Route::get('/', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/create', [AbsensiController::class, 'create'])->name('absensi.create');
    Route::post('/', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/{absensi}', [AbsensiController::class, 'show'])->name('absensi.show');
    Route::get('/{absensi}/edit', [AbsensiController::class, 'edit'])->name('absensi.edit');
    Route::put('/{absensi}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('/{absensi}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
    Route::get('/kelas-absensi', [AbsensiController::class, 'kelasAbsensi'])->name('absensi.kelas-absensi');
    Route::get('/absensi-kelas/{kelasId}', [AbsensiController::class, 'absensiKelas'])->name('absensi.absensi-kelas');
    Route::match(['get', 'post'], '/export-pdf', [AbsensiController::class, 'exportPDF'])->name('absensi.export-pdf');
    Route::post('/store-by-jadwal', [AbsensiController::class, 'storeByJadwal'])->name('absensi.store-by-jadwal');
    Route::get('/show-by-jadwal/{jadwalId}', [AbsensiController::class, 'showByJadwal'])->name('absensi.show-by-jadwal');
    Route::get('/edit-by-jadwal/{jadwalId}', [AbsensiController::class, 'editByJadwal'])->name('absensi.edit-by-jadwal');
    Route::put('/update-by-jadwal/{jadwalId}', [AbsensiController::class, 'updateByJadwal'])->name('absensi.update-by-jadwal');
    Route::get('/show-kelas-detail/{kelasId}', [AbsensiController::class, 'showKelasDetail'])->name('absensi.show-kelas-detail');

    Route::get('/api/kelas/{kelasId}/siswa', [App\Http\Controllers\Api\KelasController::class, 'getSiswa']);
});

Route::prefix('laporan')->middleware(['auth'])->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/guru', [LaporanController::class, 'guru'])->name('laporan.guru');
    Route::get('/siswa', [LaporanController::class, 'siswa'])->name('laporan.siswa');
    Route::get('/kelas', [LaporanController::class, 'kelas'])->name('laporan.kelas');
    Route::get('/jadwal', [LaporanController::class, 'jadwal'])->name('laporan.jadwal');
    Route::post('/export/{type}', [LaporanController::class, 'export'])->name('laporan.export');
});

Route::prefix('aktivitas')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', function() {
        return redirect()->route('histori.index');
    })->name('aktivitas.index');
    Route::get('/{aktivitas}', [AktivitasLogController::class, 'show'])->name('aktivitas.show');
    Route::delete('/{aktivitas}', [AktivitasLogController::class, 'destroy'])->name('aktivitas.destroy');
    Route::delete('/clear', [AktivitasLogController::class, 'clear'])->name('aktivitas.clear');
});

Route::prefix('log-sistem')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [SistemLogController::class, 'index'])->name('log-sistem.index');
    Route::get('/{systemLog}', [SistemLogController::class, 'show'])->name('log-sistem.show');
    Route::delete('/{systemLog}', [SistemLogController::class, 'destroy'])->name('log-sistem.destroy');
    Route::delete('/clear', [SistemLogController::class, 'clear'])->name('log-sistem.clear');
});

Route::prefix('users')->middleware(['auth'])->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('users.index')->middleware('check.permission:manajemen_akun');
    Route::get('/create', [UserController::class, 'create'])->name('users.create')->middleware('check.permission:manajemen_akun');
    Route::post('/', [UserController::class, 'store'])->name('users.store')->middleware('check.permission:manajemen_akun');
    Route::get('/{user}', [UserController::class, 'show'])->name('users.show')->middleware('check.permission:manajemen_akun');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('users.edit')->middleware('check.permission:manajemen_akun');
    Route::put('/{user}', [UserController::class, 'update'])->name('users.update')->middleware('check.permission:manajemen_akun');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('check.permission:manajemen_akun');
    Route::get('/{user}/reset-password', [UserController::class, 'showResetPasswordForm'])->name('users.reset-password.form')->middleware('check.permission:manajemen_akun');
    Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password')->middleware('check.permission:manajemen_akun');
    Route::post('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status')->middleware('check.permission:manajemen_akun');
});

Route::prefix('profile')->middleware(['auth'])->group(function () {
    Route::get('/', [UserController::class, 'profile'])->name('users.profile');
    Route::patch('/', [UserController::class, 'updateProfile'])->name('users.update-profile');
    Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/edit', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/reset-password', [ProfileController::class, 'resetPassword'])->name('profile.reset-password');

    Route::post('/avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.upload-avatar');
    Route::delete('/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.remove-avatar');

    Route::post('/banner', [ProfileController::class, 'uploadBanner'])->name('profile.upload-banner');
    Route::delete('/banner', [ProfileController::class, 'removeBanner'])->name('profile.remove-banner');
});

Route::prefix('histori')->middleware(['auth'])->group(function () {
    Route::get('/', [HistoriController::class, 'index'])->name('histori.index')->middleware('check.permission:histori');
});

Route::prefix('settings')->middleware(['auth'])->group(function () {
    Route::get('/', [SettingController::class, 'index'])->name('settings.index')->middleware('check.permission:pengaturan');
    Route::patch('/', [SettingController::class, 'update'])->name('settings.update')->middleware('check.permission:pengaturan');
    Route::get('/test', function () {
        if (Auth::check()) {
            $user = Auth::user();
            return response()->json([
                'authenticated' => true,
                'user_id' => $user->id,
                'user_role' => $user->role,
                'permissions' => [
                    'permission_dashboard' => \App\Models\Setting::get('permission_dashboard', '1'),
                    'permission_data_guru' => \App\Models\Setting::get('permission_data_guru', '1'),
                ]
            ]);
        } else {
            return response()->json([
                'authenticated' => false,
                'message' => 'Not authenticated'
            ]);
        }
    })->name('settings.test');
});

Route::redirect('/', '/dashboard');
<?php

namespace App\Services;

use App\Models\AktivitasLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Log;

class AktivitasLogService
{
    public static function log(
        string $action,
        string $subjectType,
        ?int $subjectId = null,
        string $description = '',
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null
    ): ?AktivitasLog
    {
        $user = $userId ? null : Auth::user();
        if (!$user && !$userId) {
            Log::warning('Attempted to log activity for non-existent user: ' . ($subjectId ?? 'unknown'));
            return null;
        }
        
        return AktivitasLog::create([
            'user_id' => $userId ?? ($user ? $user->id : null),
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $newValues['ip_address'] ?? null,
            'user_agent' => $newValues['user_agent'] ?? null,
        ]);
    }

    public static function logUserCreated(User $user): ?AktivitasLog
    {
        try {
            return self::log(
                'create',
                'User',
                $user->id,
                "User {$user->name} dibuat",
                null,
                [
                    'email' => $user->email,
                    'role' => $user->role,
                    'created_at' => $user->created_at->format('Y-m-d H:i:s'),
                ]
            );
        } catch (\Exception $e) {
            Log::error('Failed to log user creation: ' . $e->getMessage());
            return null;
        }
    }

    public static function logSiswaCreated($siswa): ?AktivitasLog
    {
        try {
            return self::log(
                'create',
                'Siswa',
                $siswa->id,
                "Siswa {$siswa->nama} dibuat",
                null,
                [
                    'nis' => $siswa->nis,
                    'kelas' => $siswa->kelas->nama_kelas ?? null,
                    'created_at' => $siswa->created_at->format('Y-m-d H:i:s'),
                ]
            );
        } catch (\Exception $e) {
            Log::error('Failed to log siswa creation: ' . $e->getMessage());
            return null;
        }
    }

    public static function logSiswaImported(int $count): ?AktivitasLog
    {
        try {
            return self::log(
                'import',
                'Siswa',
                null,
                "Import {$count} siswa",
                null,
                [
                    'count' => $count,
                    'import_time' => now()->format('Y-m-d H:i:s'),
                ]
            );
        } catch (\Exception $e) {
            Log::error('Failed to log siswa import: ' . $e->getMessage());
            return null;
        }
    }

    public static function logGuruCreated($guru): ?AktivitasLog
    {
        try {
            return self::log(
                'create',
                'Guru',
                $guru->id,
                "Guru {$guru->nama} dibuat",
                null,
                [
                    'nip' => $guru->nip,
                    'email' => $guru->email,
                    'bidang_studi' => $guru->bidang_studi,
                    'created_at' => $guru->created_at->format('Y-m-d H:i:s'),
                ]
            );
        } catch (\Exception $e) {
            Log::error('Failed to log guru creation: ' . $e->getMessage());
            return null;
        }
    }

    public static function logJadwalCreated($jadwal): ?AktivitasLog
    {
        try {
            return self::log(
                'create',
                'Jadwal',
                $jadwal->id,
                "Jadwal {$jadwal->kelas->nama_kelas} - {$jadwal->mataPelajaran->nama_mapel} dibuat",
                null,
                [
                    'kelas' => $jadwal->kelas->nama_kelas,
                    'mata_pelajaran' => $jadwal->mataPelajaran->nama_mapel,
                    'guru' => $jadwal->guru->nama,
                    'hari' => $jadwal->hari,
                    'jam_mulai' => $jadwal->jam_mulai,
                    'jam_selesai' => $jadwal->jam_selesai,
                    'created_at' => $jadwal->created_at->format('Y-m-d H:i:s'),
                ]
            );
        } catch (\Exception $e) {
            Log::error('Failed to log jadwal creation: ' . $e->getMessage());
            return null;
        }
    }

    public static function logKelasCreated($kelas): ?AktivitasLog
    {
        try {
            return self::log(
                'create',
                'Kelas',
                $kelas->id,
                "Kelas {$kelas->nama_kelas} dibuat",
                null,
                [
                    'nama_kelas' => $kelas->nama_kelas,
                    'jurusan' => $kelas->jurusan,
                    'wali_kelas' => $kelas->waliKelas->nama ?? null,
                    'created_at' => $kelas->created_at->format('Y-m-d H:i:s'),
                ]
            );
        } catch (\Exception $e) {
            Log::error('Failed to log kelas creation: ' . $e->getMessage());
            return null;
        }
    }

    public static function logUserLogin(User $user, ?string $ipAddress = null, ?string $userAgent = null): ?AktivitasLog
    {
        try {
            return self::log(
                'login',
                'User',
                null,
                "User {$user->name} login pada " . now()->format('H:i:s'),
                null,
                [
                    'login_time' => now()->format('Y-m-d H:i:s'),
                    'ip_address' => $ipAddress,
                    'user_agent' => $userAgent,
                ],
                $user->id
            );
        } catch (\Exception $e) {
            Log::error('Failed to log user login: ' . $e->getMessage());
            return null;
        }
    }

    public static function logUserLogout(User $user, ?string $ipAddress = null, ?string $userAgent = null): ?AktivitasLog
    {
        try {
            return self::log(
                'logout',
                'User',
                null,
                "User {$user->name} logout pada " . now()->format('H:i:s'),
                null,
                [
                    'logout_time' => now()->format('Y-m-d H:i:s'),
                    'ip_address' => $ipAddress,
                    'user_agent' => $userAgent,
                ],
                $user->id
            );
        } catch (\Exception $e) {
            Log::error('Failed to log user logout: ' . $e->getMessage());
            return null;
        }
    }

    public static function logFailedLogin(string $email, ?string $ipAddress = null, ?string $userAgent = null): ?AktivitasLog
    {
        try {
            return self::log(
                'login_failed',
                'User',
                null,
                "Gagal login dengan email: {$email}",
                null,
                [
                    'email' => $email,
                    'ip_address' => $ipAddress,
                    'user_agent' => $userAgent,
                    'attempt_time' => now()->format('Y-m-d H:i:s'),
                ],
                null
            );
        } catch (\Exception $e) {
            Log::error('Failed to log failed login attempt: ' . $e->getMessage());
            return null;
        }
    }

    public static function getRecent(int $limit = 10)
    {
        return AktivitasLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public static function getByDateRange($startDate, $endDate, int $limit = 50)
    {
        return AktivitasLog::with('user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }

    public static function getByUser(int $userId, int $limit = 50)
    {
        return AktivitasLog::where('user_id', $userId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }

    public static function getBySubjectType(string $type, int $limit = 50)
    {
        return AktivitasLog::where('subject_type', $type)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }
}

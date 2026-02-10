<?php

namespace App\Services;

use App\Models\SistemLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class SistemLogService
{
    
    public static function log(
        string $action,
        string $model,
        ?int $modelId = null,
        string $description = '',
        ?array $oldValues = null,
        ?array $newValues = null
    ): SistemLog {
        return SistemLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model' => $model,
            'model_id' => $modelId,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    public static function logUserCreated(User $user): SistemLog
    {
        return self::log(
            'create',
            'User',
            $user->id,
            "Membuat user baru: {$user->name} ({$user->email})",
            null,
            $user->toArray()
        );
    }

    public static function logUserUpdated(User $user, array $oldValues, array $newValues): SistemLog
    {
        return self::log(
            'update',
            'User',
            $user->id,
            "Memperbarui user: {$user->name}",
            $oldValues,
            $newValues
        );
    }

    public static function logUserDeleted(User $user): SistemLog
    {
        return self::log(
            'delete',
            'User',
            $user->id,
            "Menghapus user: {$user->name}",
            $user->toArray(),
            null
        );
    }

    public static function logGuruCreated($guru): SistemLog
    {
        return self::log(
            'create',
            'Guru',
            $guru->id,
            "Menambah guru baru: {$guru->nama}",
            null,
            $guru->toArray()
        );
    }

    public static function logGuruUpdated($guru, array $oldValues, array $newValues): SistemLog
    {
        return self::log(
            'update',
            'Guru',
            $guru->id,
            "Memperbarui guru: {$guru->nama}",
            $oldValues,
            $newValues
        );
    }

    public static function logGuruDeleted($guru): SistemLog
    {
        return self::log(
            'delete',
            'Guru',
            $guru->id,
            "Menghapus guru: {$guru->nama}",
            $guru->toArray(),
            null
        );
    }

    public static function logSiswaCreated($siswa): SistemLog
    {
        return self::log(
            'create',
            'Siswa',
            $siswa->id,
            "Menambah siswa baru: {$siswa->nama}",
            null,
            $siswa->toArray()
        );
    }

    public static function logSiswaUpdated($siswa, array $oldValues, array $newValues): SistemLog
    {
        return self::log(
            'update',
            'Siswa',
            $siswa->id,
            "Memperbarui siswa: {$siswa->nama}",
            $oldValues,
            $newValues
        );
    }

    public static function logSiswaDeleted($siswa): SistemLog
    {
        return self::log(
            'delete',
            'Siswa',
            $siswa->id,
            "Menghapus siswa: {$siswa->nama}",
            $siswa->toArray(),
            null
        );
    }

    public static function logKelasCreated($kelas): SistemLog
    {
        return self::log(
            'create',
            'Kelas',
            $kelas->id,
            "Menambah kelas baru: {$kelas->nama}",
            null,
            $kelas->toArray()
        );
    }

    public static function logKelasUpdated($kelas, array $oldValues, array $newValues): SistemLog
    {
        return self::log(
            'update',
            'Kelas',
            $kelas->id,
            "Memperbarui kelas: {$kelas->nama}",
            $oldValues,
            $newValues
        );
    }

    public static function logKelasDeleted($kelas): SistemLog
    {
        return self::log(
            'delete',
            'Kelas',
            $kelas->id,
            "Menghapus kelas: {$kelas->nama}",
            $kelas->toArray(),
            null
        );
    }

    public static function logJadwalCreated($jadwal): SistemLog
    {
        return self::log(
            'create',
            'Jadwal',
            $jadwal->id,
            "Menambah jadwal baru",
            null,
            $jadwal->toArray()
        );
    }

    public static function logJadwalUpdated($jadwal, array $oldValues, array $newValues): SistemLog
    {
        return self::log(
            'update',
            'Jadwal',
            $jadwal->id,
            "Memperbarui jadwal",
            $oldValues,
            $newValues
        );
    }

    public static function logJadwalDeleted($jadwal): SistemLog
    {
        return self::log(
            'delete',
            'Jadwal',
            $jadwal->id,
            "Menghapus jadwal",
            $jadwal->toArray(),
            null
        );
    }

    public static function getRecent(int $limit = 10)
    {
        return SistemLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public static function getByDateRange($startDate, $endDate, int $limit = 50)
    {
        return SistemLog::with('user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }

    public static function getByUser(int $userId, int $limit = 50)
    {
        return SistemLog::where('user_id', $userId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }

    public static function getByModel(string $model, int $limit = 50)
    {
        return SistemLog::where('model', $model)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }

    public static function getByAction(string $action, int $limit = 50)
    {
        return SistemLog::where('action', $action)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }
}

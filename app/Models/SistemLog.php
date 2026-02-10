<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SistemLog extends Model
{
    protected $table = 'log_sistem';
    protected $fillable = [
        'action',
        'model',
        'model_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'user_id',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['user_name'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getUserNameAttribute()
    {
        return $this->user ? $this->user->name : 'System';
    }

    public static function getActionLabel(string $action): string
    {
        return match ($action) {
            'create' => 'Membuat',
            'update' => 'Memperbarui',
            'delete' => 'Menghapus',
            'view' => 'Melihat',
            'import' => 'Mengimpor',
            'export' => 'Mengekspor',
            default => $action,
        };
    }

    public static function getModelLabel(string $model): string
    {
        return match ($model) {
            'User' => 'Pengguna',
            'Guru' => 'Guru',
            'Siswa' => 'Siswa',
            'Kelas' => 'Kelas',
            'Jadwal' => 'Jadwal',
            'MataPelajaran' => 'Mata Pelajaran',
            default => $model,
        };
    }

    public static function getIcon(string $model): string
    {
        return match ($model) {
            'User' => 'fa-user',
            'Guru' => 'fa-chalkboard-teacher',
            'Siswa' => 'fa-user-graduate',
            'Kelas' => 'fa-school',
            'Jadwal' => 'fa-calendar-alt',
            'MataPelajaran' => 'fa-book',
            default => 'fa-circle',
        };
    }

    public function getColor(): string
    {
        return match ($this->model) {
            'User' => 'blue',
            'Guru' => 'purple',
            'Siswa' => 'green',
            'Kelas' => 'orange',
            'Jadwal' => 'pink',
            'MataPelajaran' => 'indigo',
            default => 'gray',
        };
    }
}

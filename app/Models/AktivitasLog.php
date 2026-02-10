<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AktivitasLog extends Model
{
    protected $table = 'aktivitas_logs';
    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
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
        return $this->user ? $this->user->name : ($this->action === 'login_failed' ? 'Unknown User' : 'System');
    }

    public function subject()
    {
        return $this->morphTo('subject');
    }

    public static function getActionLabel(string $action): string
    {
        return match ($action) {
            'create' => 'Membuat',
            'update' => 'Memperbarui',
            'delete' => 'Menghapus',
            'import' => 'Mengimpor',
            'export' => 'Mengekspor',
            'login' => 'Login',
            'logout' => 'Logout',
            'login_failed' => 'Gagal Login',
            default => $action,
        };
    }

    public function getSubjectLabel(): string
    {
        return match ($this->subject_type) {
            'User' => 'Pengguna',
            'Guru' => 'Guru',
            'Siswa' => 'Siswa',
            'Kelas' => 'Kelas',
            'Jadwal' => 'Jadwal',
            'MataPelajaran' => 'Mata Pelajaran',
            default => $this->subject_type,
        };
    }

    public function getIcon(): string
    {
        return match ($this->subject_type) {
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
        return match ($this->subject_type) {
            'User' => 'blue',
            'Guru' => 'purple',
            'Siswa' => 'green',
            'Kelas' => 'orange',
            'Jadwal' => 'pink',
            'MataPelajaran' => 'indigo',
            default => 'gray',
        };
    }

    public function scopeForUser($query, $userName)
    {
        return $query->whereHas('user', function ($q) use ($userName) {
            $q->where('name', $userName);
        });
    }

    public function scopeForAction($query, $action)
    {
        return $query->where('action', $action);
    }
}

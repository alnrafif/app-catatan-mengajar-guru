<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\AktivitasLog;
use App\Models\User;

class Guru extends Model
{
    use HasFactory, AktivitasLog;

    protected $fillable = [
        'nip', 'nama', 'jenis_kelamin', 'tanggal_lahir', 'alamat',
        'telepon', 'email', 'gelar', 'bidang_studi', 'status',
        'tanggal_bergabung', 'foto', 'user_id'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_bergabung' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
    {
        return $this->hasOne(Kelas::class);
    }

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\AktivitasLog;
use App\Models\Guru;

class Jadwal extends Model
{
    use HasFactory, AktivitasLog;

    protected $fillable = [
        'kelas_id', 'mata_pelajaran_id', 'guru_id', 'hari',
        'jam_mulai', 'jam_selesai', 'ruangan',
        'semester', 'tahun_ajaran', 'status'
    ];

    protected $casts = [
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
}
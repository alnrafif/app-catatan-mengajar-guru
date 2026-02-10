<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsensiSiswa extends Model
{
    use HasFactory;

    protected $table = 'absensi_siswa';

    protected $fillable = [
        'siswa_id',
        'kelas_id',
        'tanggal',
        'hari',
        'status_kehadiran',
        'keterangan',
        'guru_id',
        'jadwal_id',
        'jam_masuk',
        'jam_keluar',
        'status'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_masuk' => 'datetime:H:i',
        'jam_keluar' => 'datetime:H:i',
        'status' => 'string',
        'status_kehadiran' => 'string'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeByTanggal($query, $tanggal)
    {
        return $query->where('tanggal', $tanggal);
    }

    public function scopeByKelas($query, $kelasId)
    {
        return $query->where('kelas_id', $kelasId);
    }

    public function scopeByHari($query, $hari)
    {
        return $query->where('hari', $hari);
    }

    public function scopeByStatusKehadiran($query, $status)
    {
        return $query->where('status_kehadiran', $status);
    }

    public function scopeByTanggalRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal', [$startDate, $endDate]);
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'hadir' => 'green',
            'izin' => 'blue',
            'sakit' => 'yellow',
            'alpa' => 'red'
        ];
        
        return $colors[$this->status_kehadiran] ?? 'gray';
    }

    public function getStatusIconAttribute()
    {
        $icons = [
            'hadir' => 'check-circle',
            'izin' => 'clock',
            'sakit' => 'thermometer-half',
            'alpa' => 'times-circle'
        ];
        
        return $icons[$this->status_kehadiran] ?? 'question-circle';
    }

    public function getDurasiAttribute()
    {
        if ($this->jam_masuk && $this->jam_keluar) {
            $masuk = \Carbon\Carbon::parse($this->jam_masuk);
            $keluar = \Carbon\Carbon::parse($this->jam_keluar);
            return $masuk->diffInMinutes($keluar);
        }
        
        return null;
    }
}

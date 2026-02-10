<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\AktivitasLog;

class Kelas extends Model
{
    use HasFactory, AktivitasLog;

    protected $fillable = [
        'kode_kelas', 'nama_kelas', 'tingkat', 'jurusan',
        'guru_id', 'kapasitas', 'jumlah_siswa', 'status'
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function updateJumlahSiswa()
    {
        $this->jumlah_siswa = $this->siswas()->where('status', 'aktif')->count();
        $this->save();
    }

    public function getJumlahSiswaRealtimeAttribute()
    {
        return $this->siswas()->where('status', 'aktif')->count();
    }

    public function getKapasitasTersediaAttribute()
    {
        return $this->kapasitas - $this->jumlah_siswa_realtime;
    }
}
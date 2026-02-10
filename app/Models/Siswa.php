<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\AktivitasLog;
use App\Models\User;

class Siswa extends Model
{
    use HasFactory, AktivitasLog;

    protected $fillable = [
        'nis', 'nisn', 'nama', 'jenis_kelamin', 'tanggal_lahir',
        'tempat_lahir', 'alamat', 'telepon', 'email', 'agama',
        'kelas_id', 'nama_ayah', 'nama_ibu', 'pekerjaan_ayah',
        'pekerjaan_ibu', 'telepon_orangtua', 'status', 'foto', 'tahun_masuk', 'user_id'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
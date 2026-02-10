<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\AktivitasLog;

class MataPelajaran extends Model
{
    use HasFactory, AktivitasLog;

    protected $table = 'mata_pelajaran';
    protected $fillable = [
        'kode_mapel', 
        'nama_mapel', 
        'tingkat', 
        'jurusan', 
        'jam_pelajaran', 
        'jenis', 
        'kelompok', 
        'deskripsi'
    ];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'mata_pelajaran_id');
    }
}
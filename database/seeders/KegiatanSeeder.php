<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;

class KegiatanSeeder extends Seeder
{
    
    public function run(): void
    {
        $user = User::find(1);
        $kelas = Kelas::first();
        $mapel = MataPelajaran::first();

        if ($user && $kelas && $mapel) {
            Kegiatan::create([
                'user_id' => $user->id,
                'kelas_id' => $kelas->id,
                'mata_pelajaran_id' => $mapel->id,
                'tanggal' => now(),
                'jam_mulai' => '07:00',
                'jam_selesai' => '08:30',
                'topik' => 'Pengenalan Laravel Framework',
                'deskripsi' => 'Mempelajari dasar-dasar Laravel framework untuk pemula',
                'metode_mengajar' => 'Ceramah dan Praktikum',
                'media_pembelajaran' => 'LCD, Whiteboard',
                'evaluasi' => 'Tugas praktikum'
            ]);

            Kegiatan::create([
                'user_id' => $user->id,
                'kelas_id' => $kelas->id,
                'mata_pelajaran_id' => $mapel->id,
                'tanggal' => now()->addDay(),
                'jam_mulai' => '09:00',
                'jam_selesai' => '10:30',
                'topik' => 'Database Migration dan Seeder',
                'deskripsi' => 'Mempelajari cara membuat migration dan seeder di Laravel',
                'metode_mengajar' => 'Hands-on coding',
                'media_pembelajaran' => 'Computer Lab, Projector',
                'evaluasi' => 'Quiz coding'
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Guru;

class KelasSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('kelas')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $gurus = Guru::select('id', 'nama', 'bidang_studi')->get();
        
        if ($gurus->isEmpty()) {
            $this->command->error('No gurus found. Please run GuruSeeder first.');
            return;
        }
        
        $kelas = [

            [
                'nama_kelas' => '10 IPA 1',
                'kode_kelas' => '10IPA1',
                'tingkat' => 10,
                'jurusan' => 'IPA',
                'guru_id' => $this->getGuruBySubject($gurus, 'Matematika'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => '10 IPA 2',
                'kode_kelas' => '10IPA2',
                'tingkat' => 10,
                'jurusan' => 'IPA',
                'guru_id' => $this->getGuruBySubject($gurus, 'Fisika'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => '10 IPA 3',
                'kode_kelas' => '10IPA3',
                'tingkat' => 10,
                'jurusan' => 'IPA',
                'guru_id' => $this->getGuruBySubject($gurus, 'Kimia'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => '10 IPS 1',
                'kode_kelas' => '10IPS1',
                'tingkat' => 10,
                'jurusan' => 'IPS',
                'guru_id' => $this->getGuruBySubject($gurus, 'Sejarah'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => '10 IPS 2',
                'kode_kelas' => '10IPS2',
                'tingkat' => 10,
                'jurusan' => 'IPS',
                'guru_id' => $this->getGuruBySubject($gurus, 'Geografi'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nama_kelas' => '11 IPA 1',
                'kode_kelas' => '11IPA1',
                'tingkat' => 11,
                'jurusan' => 'IPA',
                'guru_id' => $this->getGuruBySubject($gurus, 'Biologi'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => '11 IPA 2',
                'kode_kelas' => '11IPA2',
                'tingkat' => 11,
                'jurusan' => 'IPA',
                'guru_id' => $this->getGuruBySubject($gurus, 'Teknologi Informasi'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => '11 IPS 1',
                'kode_kelas' => '11IPS1',
                'tingkat' => 11,
                'jurusan' => 'IPS',
                'guru_id' => $this->getGuruBySubject($gurus, 'Seni Budaya'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => '11 IPS 2',
                'kode_kelas' => '11IPS2',
                'tingkat' => 11,
                'jurusan' => 'IPS',
                'guru_id' => $this->getGuruBySubject($gurus, 'Bahasa Indonesia'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nama_kelas' => '12 IPA 1',
                'kode_kelas' => '12IPA1',
                'tingkat' => 12,
                'jurusan' => 'IPA',
                'guru_id' => $this->getGuruBySubject($gurus, 'Matematika'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => '12 IPA 2',
                'kode_kelas' => '12IPA2',
                'tingkat' => 12,
                'jurusan' => 'IPA',
                'guru_id' => $this->getGuruBySubject($gurus, 'Fisika'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => '12 IPS 1',
                'kode_kelas' => '12IPS1',
                'tingkat' => 12,
                'jurusan' => 'IPS',
                'guru_id' => $this->getGuruBySubject($gurus, 'Sejarah'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => '12 IPS 2',
                'kode_kelas' => '12IPS2',
                'tingkat' => 12,
                'jurusan' => 'IPS',
                'guru_id' => $this->getGuruBySubject($gurus, 'PJOK'),
                'kapasitas' => 36,
                'jumlah_siswa' => 0,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        
        DB::table('kelas')->insert($kelas);
        
        $this->command->info('Successfully created ' . count($kelas) . ' classes with wali kelas assignment.');
    }

    private function getGuruBySubject($gurus, $subject)
    {
        $guru = $gurus->firstWhere('bidang_studi', $subject);
        
        if ($guru) {
            return $guru->id;
        }

        return $gurus->first()->id;
    }
}

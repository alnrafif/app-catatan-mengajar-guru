<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Kelas;
use App\Models\Siswa;

class AbsensiSiswaSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('absensi_siswa')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $kelas = Kelas::all();
        $siswaData = [];
        
        if ($kelas->isEmpty()) {
            $this->command->error('No kelas found. Please run KelasSeeder and SiswaSeeder first.');
            return;
        }

        foreach ($kelas as $kelasItem) {

            $siswas = Siswa::where('kelas_id', $kelasItem->id)->get();
            
            if ($siswas->isEmpty()) {
                continue;
            }

            $tanggal = '2026-01-29';
            $hari = 'kamis';
            
            foreach ($siswas as $siswa) {
                $siswaData[] = [
                    'siswa_id' => $siswa->id,
                    'kelas_id' => $kelasItem->id,
                    'tanggal' => $tanggal,
                    'hari' => $hari,
                    'status_kehadiran' => 'hadir',
                    'keterangan' => null,
                    'guru_id' => null,
                    'jam_masuk' => null,
                    'jam_keluar' => null,
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if (!empty($siswaData)) {
            DB::table('absensi_siswa')->insert($siswaData);
        }
        
        $this->command->info('✓ Successfully created ' . count($siswaData) . ' absensi siswa records.');
    }
}

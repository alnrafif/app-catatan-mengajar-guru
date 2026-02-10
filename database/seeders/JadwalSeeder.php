<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Guru;

class JadwalSeeder extends Seeder
{
    private $jamPelajaran = [
        ['07:00', '07:45'],
        ['07:45', '08:30'],
        ['08:30', '09:15'],
        ['09:30', '10:15'], // Istirahat 15 menit
        ['10:15', '11:00'],
        ['11:00', '11:45'],
        ['12:30', '13:15'], // Istirahat siang
        ['13:15', '14:00'],
        ['14:00', '14:45']
    ];
    
    private $ruangan = ['LAB-01', 'LAB-02', 'LAB-03', 'R-101', 'R-102', 'R-103', 'R-201', 'R-202', 'R-203', 'AULA'];
    
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('jadwals')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $kelas = Kelas::all();
        $mapels = MataPelajaran::all();
        $gurus = Guru::all();
        
        if ($kelas->isEmpty() || $mapels->isEmpty() || $gurus->isEmpty()) {
            $this->command->error('Required data (kelas, mapel, or guru) not found. Please run other seeders first.');
            return;
        }
        
        $this->command->info('Found ' . $kelas->count() . ' classes, ' . $mapels->count() . ' subjects, ' . $gurus->count() . ' teachers');
        
        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $semester = 'ganjil';
        $tahun_ajaran = date('Y') . '/' . (date('Y') + 1);
        
        $jadwalData = [];

        $usedTeacherSlots = [];
        
        foreach ($kelas as $kelasIndex => $kelasItem) {
            $tingkat = substr($kelasItem->nama_kelas, 0, 2);

            $subjects = $this->getSubjectsForClass($tingkat, $mapels);

            $subjectsArray = $subjects->all();
            $subjectChunks = array_chunk($subjectsArray, 2);
            
            foreach ($hari as $dayIndex => $day) {
                if (!isset($subjectChunks[$dayIndex])) {
                    continue;
                }
                
                $daySubjects = $subjectChunks[$dayIndex];

                $timeSlots = $this->getTimeSlotsForDay($dayIndex, $kelasIndex);
                
                foreach ($daySubjects as $index => $subject) {
                    if (!isset($timeSlots[$index])) {
                        continue;
                    }

                    $guru = $this->findTeacherForSubject($subject, $gurus, $jadwalData, $day, $timeSlots[$index], $usedTeacherSlots);
                    if (!$guru) {
                        continue;
                    }

                    $usedTeacherSlots[] = [
                        'guru_id' => $guru->id,
                        'hari' => $day,
                        'jam_mulai' => $timeSlots[$index][0],
                        'jam_selesai' => $timeSlots[$index][1]
                    ];
                    
                    $jadwalData[] = [
                        'kelas_id' => $kelasItem->id,
                        'mata_pelajaran_id' => $subject->id,
                        'guru_id' => $guru->id,
                        'hari' => $day,
                        'jam_mulai' => $timeSlots[$index][0],
                        'jam_selesai' => $timeSlots[$index][1],
                        'ruangan' => $this->ruangan[array_rand($this->ruangan)],
                        'semester' => $semester,
                        'tahun_ajaran' => $tahun_ajaran,
                        'status' => 'aktif',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        if (!empty($jadwalData)) {
            DB::table('jadwals')->insert($jadwalData);
        }
        
        $this->command->info('Successfully created ' . count($jadwalData) . ' jadwal records.');
    }
    
    private function getSubjectsForClass($tingkat, $mapels)
    {

        $subjectNames = [
            '10' => ['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Fisika', 'Kimia', 'Biologi', 'Sejarah Indonesia', 'Geografi', 'Ekonomi', 'Sosiologi'],
            '11' => ['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Fisika', 'Kimia', 'Biologi', 'Sejarah Indonesia', 'Geografi', 'Ekonomi', 'Sosiologi'],
            '12' => ['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Fisika', 'Kimia', 'Biologi', 'Sejarah Indonesia', 'Geografi', 'Ekonomi', 'Sosiologi']
        ];
        
        $names = $subjectNames[$tingkat] ?? $subjectNames['10'];
        
        return $mapels->filter(function($mapel) use ($names) {
            return in_array($mapel->nama_mapel, $names);
        })->take(10);
    }
    
    private function getTimeSlotsForDay($dayIndex, $kelasIndex)
    {

        $allSlots = $this->jamPelajaran;

        $dayOffset = $dayIndex * 5;
        $classOffset = $kelasIndex * 3;
        $baseIndex = ($dayOffset + $classOffset) % count($allSlots);

        return [
            $allSlots[$baseIndex % count($allSlots)],
            $allSlots[($baseIndex + 1) % count($allSlots)]
        ];
    }
    
    private function findTeacherForSubject($subject, $gurus, $jadwalData, $day, $timeSlot, &$usedTeacherSlots)
    {

        $subjectName = strtolower($subject->nama_mapel);

        $availableTeachers = $gurus->filter(function($guru) use ($subjectName) {
            $bidang = strtolower($guru->bidang_studi);
            $expectedBidang = $this->getBidangFromMapel($subjectName);

            if ($bidang === $expectedBidang) {
                return true;
            }

            $relatedFields = [
                'matematika' => ['matematika'],
                'bahasa indonesia' => ['bahasa indonesia'],
                'fisika' => ['fisika'],
                'kimia' => ['kimia'],
                'biologi' => ['biologi'],
                'sejarah indonesia' => ['sejarah indonesia'],
                'sejarah' => ['sejarah'],
                'bahasa inggris' => ['bahasa inggris'],
                'ekonomi' => ['ekonomi'],
                'sosiologi' => ['sosiologi'],
                'geografi' => ['geografi'],
                'teknologi informasi' => ['teknologi informasi'],
                'seni budaya' => ['seni budaya'],
                'pjok' => ['pjok']
            ];
            
            foreach ($relatedFields as $subject => $fields) {
                if (str_contains($subjectName, $subject)) {
                    if (in_array($bidang, $fields)) {
                        return true;
                    }
                }
            }
            
            return false;
        });
        
        if ($availableTeachers->isEmpty()) {

            $this->command->warn("No teacher found for subject: {$subject->nama_mapel} (expected: {$this->getBidangFromMapel($subjectName)})");
            return null;
        }

        $filteredTeachers = $availableTeachers->filter(function($guru) use ($subjectName, $jadwalData, $day, $timeSlot, $usedTeacherSlots) {

            $hasConflict = collect($jadwalData)
                ->where('guru_id', $guru->id)
                ->where('hari', $day)
                ->where(function($query) use ($timeSlot) {
                    $jamMulai = $timeSlot[0];
                    $jamSelesai = $timeSlot[1];

                    return ($jamMulai >= $jamMulai && $jamMulai < $jamSelesai) ||
                           ($jamSelesai > $jamMulai && $jamSelesai <= $jamSelesai) ||
                           ($jamMulai <= $jamMulai && $jamSelesai >= $jamSelesai);
                })
                ->isNotEmpty();

            $hasSlotConflict = collect($usedTeacherSlots)
                ->where('guru_id', $guru->id)
                ->where('hari', $day)
                ->where(function($query) use ($timeSlot) {
                    $usedJamMulai = $timeSlot[0];
                    $usedJamSelesai = $timeSlot[1];
                    
                    return ($usedJamMulai >= $usedJamMulai && $usedJamMulai < $usedJamSelesai) ||
                           ($usedJamSelesai > $usedJamMulai && $usedJamSelesai <= $usedJamSelesai) ||
                           ($usedJamMulai <= $usedJamMulai && $usedJamSelesai >= $usedJamSelesai);
                });

            return !$hasConflict && !$hasSlotConflict;
        });

        if ($filteredTeachers->isEmpty()) {
            $filteredTeachers = $availableTeachers;
        }

        $teacherCounts = [];
        foreach ($filteredTeachers as $guru) {
            $teacherCounts[$guru->id] = collect($jadwalData)
                ->where('guru_id', $guru->id)
                ->where('hari', $day)
                ->count();
        }

        if (empty($teacherCounts)) {
            return null;
        }
        
        $minCount = min($teacherCounts);
        $candidates = array_keys($teacherCounts, $minCount);

        $selectedTeacherId = $candidates[array_rand($candidates)];
        
        return $filteredTeachers->firstWhere('id', $selectedTeacherId);
    }
    
    private function getBidangFromMapel($namaMapel)
    {
        $mapelToBidang = [
            'matematika' => 'Matematika',
            'bahasa indonesia' => 'Bahasa Indonesia',
            'fisika' => 'Fisika',
            'kimia' => 'Kimia',
            'biologi' => 'Biologi',
            'sejarah indonesia' => 'Sejarah',
            'sejarah' => 'Sejarah',
            'bahasa inggris' => 'Bahasa Inggris',
            'tik' => 'Teknologi Informasi',
            'teknologi informasi' => 'Teknologi Informasi',
            'seni budaya' => 'Seni Budaya',
            'pjok' => 'PJOK',
            'ekonomi' => 'Ekonomi',
            'sosiologi' => 'Sosiologi',
            'geografi' => 'Geografi',
            'antropologi' => 'Sosiologi',
            'ppkn' => 'PPKN',
            'kwu' => 'Kewirausahaan',
            'bimbingan konseling' => 'Bimbingan Konseling',
            'prakarya' => 'Prakarya dan Kewirausahaan'
        ];
        
        foreach ($mapelToBidang as $key => $bidang) {
            if (str_contains($namaMapel, $key)) {
                return $bidang;
            }
        }

        if (str_contains($namaMapel, 'matematika')) return 'Matematika';
        if (str_contains($namaMapel, 'bahasa indonesia')) return 'Bahasa Indonesia';
        if (str_contains($namaMapel, 'bahasa inggris')) return 'Bahasa Inggris';
        if (str_contains($namaMapel, 'fisika')) return 'Fisika';
        if (str_contains($namaMapel, 'kimia')) return 'Kimia';
        if (str_contains($namaMapel, 'biologi')) return 'Biologi';
        if (str_contains($namaMapel, 'sejarah')) return 'Sejarah';
        if (str_contains($namaMapel, 'geografi')) return 'Geografi';
        if (str_contains($namaMapel, 'ekonomi')) return 'Ekonomi';
        if (str_contains($namaMapel, 'sosiologi')) return 'Sosiologi';
        
        return 'Umum';
    }
}

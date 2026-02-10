<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Guru;

class JadwalSeederFixed extends Seeder
{
    public function run()
    {
        echo "🔧 MEMULAI JADWAL SEEDER FIXED (ANTI-KONFLIK)...\n";

        Jadwal::query()->delete();

        $kelas = Kelas::where('status', 'aktif')->get();
        $mapels = MataPelajaran::all();
        $gurus = Guru::where('status', 'aktif')->get();
        
        echo "Found " . $kelas->count() . " classes, " . $mapels->count() . " subjects, " . $gurus->count() . " teachers\n";
        
        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $semester = 'ganjil';
        $tahun_ajaran = 2026;

        $timeSlots = [
            ['07:00', '07:45'],
            ['07:45', '08:30'],
            ['08:30', '09:15'],
            ['09:30', '10:15'],
            ['10:15', '11:00'],
            ['11:00', '11:45'],
            ['12:30', '13:15'],
            ['13:15', '14:00'],
            ['14:00', '14:45']
        ];
        
        $ruangan = ['LAB-01', 'LAB-02', 'LAB-03', 'R-101', 'R-102', 'R-103', 'R-201', 'R-202', 'R-203', 'AULA'];
        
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

                $dayTimeSlots = $this->getUniqueTimeSlots($dayIndex, $kelasIndex, $timeSlots);
                
                foreach ($daySubjects as $index => $subject) {
                    if (!isset($dayTimeSlots[$index])) {
                        continue;
                    }
                    
                    $timeSlot = $dayTimeSlots[$index];

                    $guru = $this->findTeacherForSubject($subject, $gurus, $jadwalData, $day, $timeSlot, $usedTeacherSlots);
                    if (!$guru) {
                        echo "⚠️  No teacher found for {$subject->nama_mapel}\n";
                        continue;
                    }

                    $teacherSlotKey = $guru->id . '_' . $day . '_' . $timeSlot[0] . '_' . $timeSlot[1];
                    if (isset($usedTeacherSlots[$teacherSlotKey])) {
                        echo "⚠️  Teacher {$guru->nama} already has slot {$timeSlot[0]}-{$timeSlot[1]} on {$day}\n";
                        continue;
                    }

                    $usedTeacherSlots[$teacherSlotKey] = true;
                    
                    $jadwalData[] = [
                        'kelas_id' => $kelasItem->id,
                        'mata_pelajaran_id' => $subject->id,
                        'guru_id' => $guru->id,
                        'hari' => $day,
                        'jam_mulai' => $timeSlot[0],
                        'jam_selesai' => $timeSlot[1],
                        'ruangan' => $ruangan[array_rand($ruangan)],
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
            echo "Successfully created " . count($jadwalData) . " jadwal records.\n";
        }
        
        echo "✅ JADWAL SEEDER FIXED SELESAI!\n";
    }
    
    private function getSubjectsForClass($tingkat, $mapels)
    {
        $subjectNames = [
            '10' => ['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Bahasa Indonesia', 'Bahasa Inggris', 'Sejarah Indonesia', 'Geografi', 'Ekonomi', 'Sosiologi'],
            '11' => ['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Bahasa Indonesia', 'Bahasa Inggris', 'Sejarah Indonesia', 'Geografi', 'Ekonomi', 'Sosiologi'],
            '12' => ['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Bahasa Indonesia', 'Bahasa Inggris', 'Sejarah Indonesia', 'Geografi', 'Ekonomi', 'Sosiologi']
        ];
        
        $names = $subjectNames[$tingkat] ?? $subjectNames['10'];
        
        return $mapels->filter(function($mapel) use ($names) {
            return in_array($mapel->nama_mapel, $names);
        })->take(10);
    }
    
    private function getUniqueTimeSlots($dayIndex, $kelasIndex, $allSlots)
    {

        $baseIndex = ($dayIndex * 10 + $kelasIndex * 5) % count($allSlots);
        
        return [
            $allSlots[$baseIndex % count($allSlots)],
            $allSlots[($baseIndex + 1) % count($allSlots)]
        ];
    }
    
    private function findTeacherForSubject($subject, $gurus, $jadwalData, $day, $timeSlot, $usedTeacherSlots)
    {
        $subjectName = strtolower($subject->nama_mapel);

        $availableTeachers = $gurus->filter(function($guru) use ($subjectName) {
            $bidang = strtolower($guru->bidang_studi);
            $expectedBidang = $this->getBidangFromMapel($subjectName);
            
            return $bidang === $expectedBidang;
        });
        
        if ($availableTeachers->isEmpty()) {
            return null;
        }

        $teacherCounts = [];
        foreach ($availableTeachers as $guru) {
            $teacherCounts[$guru->id] = collect($jadwalData)
                ->where('guru_id', $guru->id)
                ->where('hari', $day)
                ->count();
        }
        
        if (empty($teacherCounts)) {
            return $availableTeachers->first();
        }
        
        $minCount = min($teacherCounts);
        $candidates = array_keys($teacherCounts, $minCount);
        
        return $availableTeachers->firstWhere('id', $candidates[0]);
    }
    
    private function getBidangFromMapel($subjectName)
    {
        $subjectMap = [
            'matematika' => 'matematika',
            'fisika' => 'fisika',
            'kimia' => 'kimia',
            'biologi' => 'biologi',
            'bahasa indonesia' => 'bahasa indonesia',
            'bahasa inggris' => 'bahasa inggris',
            'sejarah indonesia' => 'sejarah indonesia',
            'geografi' => 'geografi',
            'ekonomi' => 'ekonomi',
            'sosiologi' => 'sosiologi'
        ];
        
        foreach ($subjectMap as $subject => $bidang) {
            if (str_contains($subjectName, $subject)) {
                return $bidang;
            }
        }
        
        return 'umum';
    }
}

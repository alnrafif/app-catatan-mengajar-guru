<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Kelas;

class SiswaSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('siswas')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $siswaData = [];
        $classes = Kelas::all();
        
        if ($classes->isEmpty()) {
            $this->command->error('No classes found. Please run KelasSeeder first.');
            return;
        }
        
        $studentsPerClass = 30;
        $totalStudents = $studentsPerClass * $classes->count();
        
        foreach ($classes as $class) {
            for ($i = 1; $i <= $studentsPerClass; $i++) {
                $firstName = $this->firstNames[array_rand($this->firstNames)];
                $lastName = $this->lastNames[array_rand($this->lastNames)];
                $fullName = $firstName . ' ' . $lastName;
                
                $siswaData[] = [
                    'nis' => $this->generateNIS(),
                    'nisn' => $this->generateNISN(),
                    'nama' => $fullName,
                    'jenis_kelamin' => rand(0, 1) ? 'L' : 'P',
                    'agama' => $this->getRandomAgama(),
                    'tempat_lahir' => $this->getRandomCity(),
                    'tanggal_lahir' => Carbon::now()->subYears(rand(15, 18))->subDays(rand(0, 365)),
                    'alamat' => $this->generateRandomAddress(),
                    'telepon' => $this->generatePhoneNumber(),
                    'email' => strtolower(str_replace(' ', '.', $fullName)) . '.' . uniqid() . '@student.sma.dev',
                    'nama_ayah' => $this->generateParentName('ayah'),
                    'pekerjaan_ayah' => $this->getRandomJob(),
                    'nama_ibu' => $this->generateParentName('ibu'),
                    'pekerjaan_ibu' => $this->getRandomJob(),
                    'telepon_orangtua' => $this->generatePhoneNumber(),
                    'kelas_id' => $class->id,
                    'status' => 'aktif',
                    'tahun_masuk' => Carbon::now()->subYears(rand(1, 3))->year,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                
                if (count($siswaData) >= $totalStudents) {
                    break 2;
                }
            }
        }

        DB::table('siswas')->insert($siswaData);
        
        $this->command->info('Successfully created ' . count($siswaData) . ' students.');
    }
    
    private function generateNIS()
    {
        return rand(10000, 99999) . rand(10, 99);
    }
    
    private function generateNISN()
    {
        return rand(1000000000, 9999999999);
    }
    
    private function getRandomCity()
    {
        $cities = ['Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Semarang', 'Makassar', 'Palembang', 'Tangerang', 'Depok', 'Bekasi'];
        return $cities[array_rand($cities)];
    }
    
    private function generateRandomAddress()
    {
        $streets = ['Jl. Sudirman', 'Jl. Thamrin', 'Jl. Gatot Subroto', 'Jl. Merdeka', 'Jl. Diponegoro', 'Jl. Ahmad Yani', 'Jl. Pahlawan', 'Jl. Veteran', 'Jl. Kartini', 'Jl. Rajawali'];
        $numbers = rand(1, 999);
        $cities = $this->getRandomCity();
        
        return $streets[array_rand($streets)] . ' No. ' . $numbers . ', ' . $cities;
    }
    
    private function generatePhoneNumber()
    {
        $prefixes = ['081', '082', '083', '085', '087', '088'];
        $prefix = $prefixes[array_rand($prefixes)];
        $number = rand(100000000, 999999999);
        
        return $prefix . '-' . $number;
    }
    
    private function getRandomAgama()
    {
        $agamas = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu'];
        return $agamas[array_rand($agamas)];
    }
    
    private function generateParentName($type)
    {
        $firstNames = $type === 'ayah' ? 
            ['Ahmad', 'Budi', 'Candra', 'Dedi', 'Eko', 'Fajar', 'Gunawan', 'Hendra', 'Iwan', 'Joko'] :
            ['Siti', 'Dewi', 'Ratna', 'Sri', 'Indah', 'Fitri', 'Wati', 'Maya', 'Nina', 'Rina'];
            
        $lastNames = ['Santoso', 'Wijaya', 'Kusuma', 'Putra', 'Sari', 'Wati', 'Nugroho', 'Pratama', 'Hidayat', 'Rahayu'];
        
        return $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    }
    
    private function getRandomJob()
    {
        $jobs = [
            'Pegawai Swasta', 'PNS', 'Wiraswasta', 'Petani', 'Buruh', 
            'Guru', 'Dokter', 'Insinyur', 'Polisi', 'Tentara',
            'Pedagang', 'Supir', 'Mekanik', 'Karyawan', 'Pengusaha'
        ];
        
        return $jobs[array_rand($jobs)];
    }

    private $firstNames = [
        'Ahmad', 'Budi', 'Candra', 'Dedi', 'Eko', 'Fajar', 'Gunawan', 'Hendra', 'Iwan', 'Joko',
        'Rina', 'Siti', 'Dewi', 'Fitri', 'Maya', 'Nina', 'Putri', 'Ratna', 'Sri', 'Wati',
        'Abdul', 'Muhammad', 'Ahmad', 'Zainal', 'Fajar', 'Rizki', 'Andi', 'Budi', 'Cahyo', 'Dwi'
    ];
    
    private $lastNames = [
        'Santoso', 'Wijaya', 'Kusuma', 'Putra', 'Sari', 'Wati', 'Nugroho', 'Pratama', 'Hidayat', 'Rahayu',
        'Saputra', 'Hidayatullah', 'Fauzi', 'Rahman', 'Hakim', 'Siregar', 'Lubis', 'Nasution', 'Sinaga', 'Simanjuntak'
    ];
}
